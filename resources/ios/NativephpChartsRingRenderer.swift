import SwiftUI

/// A ring filled clockwise from the top, with round ends.
struct NativephpChartsRingRenderer: View {
    let node: NativeUINode

    @Environment(\.colorScheme) private var colorScheme

    var body: some View {
        let props = node.props
        let value = min(max(Double(props.getFloat("value")), 0), 1)
        let size = CGFloat(props.getFloat("size", default: 120))
        let stroke = CGFloat(props.getFloat("stroke", default: 12))
        let label = props.getString("a11y_label")

        ZStack {
            Circle()
                .stroke(NativephpChartsSupport.color(props, "track_color", scheme: colorScheme), lineWidth: stroke)
            Circle()
                .trim(from: 0, to: value)
                .stroke(NativephpChartsSupport.color(props, "color", scheme: colorScheme), style: StrokeStyle(lineWidth: stroke, lineCap: .round))
                .rotationEffect(.degrees(-90))
                .animation(.easeOut(duration: 0.4), value: value)
        }
        .padding(stroke / 2)
        .frame(width: size, height: size)
        .accessibilityElement()
        .accessibilityLabel(label)
        .accessibilityValue(Text(value, format: .percent.precision(.fractionLength(0))))
    }
}
