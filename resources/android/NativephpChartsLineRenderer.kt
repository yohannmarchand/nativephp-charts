package com.yohannmarchand.nativephpcharts.ui

import androidx.compose.runtime.Composable
import androidx.compose.ui.Modifier
import com.nativephp.mobile.ui.nativerender.NativeUINode

/**
 * These charts are drawn on iOS only: on Android this element draws nothing, so the app still builds.
 */
object NativephpChartsLineRenderer {
    @Composable
    fun Render(node: NativeUINode, modifier: Modifier) {
    }
}
