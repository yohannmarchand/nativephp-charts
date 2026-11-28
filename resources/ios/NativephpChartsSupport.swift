import SwiftUI

/// Shared reading of the chart props: the light and dark colours resolved from the theme in PHP, and numbers shown
/// in the device's language with the unit the screen asks for.
enum NativephpChartsSupport {
    static func color(light: String, dark: String, scheme: ColorScheme) -> Color {
        Color(argb: ColorParser.parse(scheme == .dark ? dark : light, default: 0xFF000000))
    }

    static func color(_ props: GenericProps, _ key: String, scheme: ColorScheme) -> Color {
        color(light: props.getString(key), dark: props.getString(key + "_dark"), scheme: scheme)
    }

    static func format(_ value: Double, decimals: Int, suffix: String) -> String {
        value.formatted(.number.precision(.fractionLength(decimals))) + suffix
    }

    static func decode<T: Decodable>(_ type: T.Type, from json: String) -> T? {
        guard let data = json.data(using: .utf8) else { return nil }
        return try? JSONDecoder().decode(type, from: data)
    }
}
