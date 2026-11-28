import Charts
import SwiftUI

private struct NativephpChartsBar: Decodable {
    let label: String
    let value: Double
    let highlight: Bool
}

/// The look of one bar: its colour, and the value written past its end when the chart shows values.
private struct BarStyle {
    let color: Color
    let horizontal: Bool
    let caption: String?

    func apply(to mark: BarMark) -> some ChartContent {
        mark
            .foregroundStyle(color)
            .cornerRadius(4)
            .annotation(position: horizontal ? .trailing : .top, alignment: horizontal ? .leading : .center) {
                if let caption {
                    Text(caption)
                        .font(.caption2)
                        .foregroundStyle(.secondary)
                }
            }
    }
}

/// Bars drawn with Swift Charts, vertical or horizontal, the highlighted ones in the highlight colour. Each bar is
/// placed by its position, so two bars may share a label.
struct NativephpChartsBarRenderer: View {
    let node: NativeUINode

    @Environment(\.colorScheme) private var colorScheme

    var body: some View {
        let props = node.props
        let bars = NativephpChartsSupport.decode([NativephpChartsBar].self, from: props.getString("data")) ?? []
        let horizontal = props.getString("orientation") == "horizontal"
        let color = NativephpChartsSupport.color(props, "color", scheme: colorScheme)
        let highlightColor = NativephpChartsSupport.color(props, "highlight_color", scheme: colorScheme)
        let showValues = props.getBool("show_values")
        let decimals = props.getInt("decimals")
        let suffix = props.getString("value_suffix")

        Chart(Array(bars.enumerated()), id: \.offset) { index, bar in
            let position = PlottableValue.value("Position", String(index))
            let value = PlottableValue.value("Valeur", bar.value)
            let style = BarStyle(
                color: bar.highlight ? highlightColor : color,
                horizontal: horizontal,
                caption: showValues ? NativephpChartsSupport.format(bar.value, decimals: decimals, suffix: suffix) : nil
            )

            if horizontal {
                style.apply(to: BarMark(x: value, y: position))
            } else {
                style.apply(to: BarMark(x: position, y: value))
            }
        }
        .chartXAxis {
            if !horizontal {
                AxisMarks { value in
                    AxisValueLabel { Text(Self.label(of: value, in: bars)) }
                }
            }
        }
        .chartYAxis {
            if horizontal {
                AxisMarks(position: .leading) { value in
                    AxisValueLabel { Text(Self.label(of: value, in: bars)) }
                }
            } else {
                AxisMarks()
            }
        }
        .frame(height: CGFloat(props.getFloat("height", default: 180)))
        .accessibilityLabel(props.getString("a11y_label"))
    }

    private static func label(of value: AxisValue, in bars: [NativephpChartsBar]) -> String {
        guard let position = value.as(String.self), let index = Int(position), bars.indices.contains(index) else { return "" }
        return bars[index].label
    }
}
