import Charts
import SwiftUI

private struct NativephpChartsLineData: Decodable {
    struct Series: Decodable {
        let name: String
        let color: String
        let colorDark: String
        let values: [Double?]
        let area: Bool
    }

    let labels: [String]
    let series: [Series]
}

private extension NativephpChartsLineData.Series {
    enum CodingKeys: String, CodingKey {
        case name, color, values, area
        case colorDark = "color_dark"
    }
}

private struct NativephpChartsLinePoint: Identifiable {
    let series: Int
    let name: String
    let index: Int
    let value: Double
    let area: Bool
    /// The unbroken stretch of the series this point belongs to: an empty value starts a new one, leaving a gap.
    let stretch: String

    var id: String { "\(series)-\(index)" }
}

/// Curves drawn with Swift Charts over shared labels. Dragging a finger along the chart shows the values under it,
/// on the device, without a round trip to PHP.
struct NativephpChartsLineRenderer: View {
    let node: NativeUINode

    @Environment(\.colorScheme) private var colorScheme
    @State private var selectedPosition: Double?

    var body: some View {
        let props = node.props
        let data = NativephpChartsSupport.decode(NativephpChartsLineData.self, from: props.getString("data")) ?? NativephpChartsLineData(labels: [], series: [])
        let decimals = props.getInt("decimals")
        let suffix = props.getString("value_suffix")
        let colors = data.series.map { NativephpChartsSupport.color(light: $0.color, dark: $0.colorDark, scheme: colorScheme) }
        let points = Self.points(of: data)
        let lastIndex = max(data.labels.count - 1, 1)
        let selectedIndex = selectedPosition.map { Int($0.rounded()) }

        Chart {
            ForEach(points.filter(\.area)) { point in
                AreaMark(
                    x: .value("Position", point.index),
                    y: .value("Valeur", point.value),
                    series: .value("Série", point.stretch),
                    stacking: .unstacked
                )
                .foregroundStyle(colors[point.series].opacity(0.08))
                .interpolationMethod(.monotone)
            }

            ForEach(points) { point in
                LineMark(
                    x: .value("Position", point.index),
                    y: .value("Valeur", point.value),
                    series: .value("Série", point.stretch)
                )
                .foregroundStyle(colors[point.series])
                .lineStyle(StrokeStyle(lineWidth: 2.5, lineCap: .round, lineJoin: .round))
                .interpolationMethod(.monotone)
            }

            if let selectedIndex, data.labels.indices.contains(selectedIndex) {
                RuleMark(x: .value("Position", selectedIndex))
                    .foregroundStyle(Color.secondary.opacity(0.35))
                    .annotation(position: .top, spacing: 4, overflowResolution: .init(x: .fit(to: .chart), y: .disabled)) {
                        VStack(alignment: .leading, spacing: 2) {
                            Text(data.labels[selectedIndex])
                                .font(.caption2)
                                .foregroundStyle(.secondary)
                            ForEach(points.filter { $0.index == selectedIndex }) { point in
                                Text("\(point.name) : \(NativephpChartsSupport.format(point.value, decimals: decimals, suffix: suffix))")
                                    .font(.caption.weight(.semibold))
                                    .foregroundStyle(colors[point.series])
                            }
                        }
                        .padding(6)
                        .background(.regularMaterial, in: RoundedRectangle(cornerRadius: 8))
                    }
            }
        }
        .chartXScale(domain: 0...lastIndex, range: .plotDimension(padding: 16))
        .chartXAxis {
            AxisMarks(values: Self.tickIndices(count: data.labels.count)) { value in
                AxisGridLine()
                AxisValueLabel {
                    if let index = value.as(Int.self), data.labels.indices.contains(index) {
                        Text(data.labels[index])
                    }
                }
            }
        }
        .chartLegend(.hidden)
        .chartXSelection(value: $selectedPosition)
        .frame(height: CGFloat(props.getFloat("height", default: 200)))
        .accessibilityLabel(props.getString("a11y_label"))
    }

    private static func points(of data: NativephpChartsLineData) -> [NativephpChartsLinePoint] {
        data.series.enumerated().flatMap { seriesIndex, series in
            var stretch = 0
            return series.values.enumerated().compactMap { index, value -> NativephpChartsLinePoint? in
                guard let value else {
                    stretch += 1
                    return nil
                }
                return NativephpChartsLinePoint(series: seriesIndex, name: series.name, index: index, value: value, area: series.area, stretch: "\(seriesIndex)-\(stretch)")
            }
        }
    }

    /// Every label up to six, otherwise one in every few, the first and the last always among them.
    private static func tickIndices(count: Int) -> [Int] {
        guard count > 6 else { return Array(0..<count) }
        let step = Int((Double(count - 1) / 5).rounded(.up))
        let ticks = Array(stride(from: 0, to: count - 1, by: step)).filter { count - 1 - $0 >= step }
        return ticks + [count - 1]
    }
}
