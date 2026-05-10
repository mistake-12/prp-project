<template>
  <view class="ring-chart-container">
    <canvas 
      canvas-id="ringChart" 
      id="ringChart"
      class="ring-chart-canvas"
      :style="{ width: canvasSize + 'px', height: canvasSize + 'px' }"
    ></canvas>
    <view class="ring-chart-center">
      <text class="ring-chart-value">{{ value }}%</text>
    </view>
    <view class="ring-chart-label">
      <text>{{ label }}</text>
    </view>
  </view>
</template>

<script>
export default {
  name: 'RingChart',
  props: {
    value: {
      type: Number,
      default: 82
    },
    label: {
      type: String,
      default: '中度放松'
    },
    size: {
      type: Number,
      default: 200
    },
    color: {
      type: String,
      default: '#0e9d60'
    }
  },
  data() {
    return {
      canvasSize: 200
    }
  },
  mounted() {
    this.canvasSize = this.size
    this.$nextTick(() => {
      this.drawChart()
    })
  },
  watch: {
    value() {
      this.drawChart()
    }
  },
  methods: {
    drawChart() {
      // #ifdef MP-WEIXIN || MP-ALIPAY || MP-BAIDU || MP-TOUTIAO || MP-QQ
      const ctx = uni.createCanvasContext('ringChart', this)
      // #endif
      // #ifdef H5 || APP-PLUS
      const query = uni.createSelectorQuery().in(this)
      query.select('#ringChart').fields({ node: true, size: true }).exec((res) => {
        if (res[0]) {
          const canvas = res[0].node
          const ctx = canvas.getContext('2d')
          const dpr = uni.getSystemInfoSync().pixelRatio
          canvas.width = res[0].width * dpr
          canvas.height = res[0].height * dpr
          ctx.scale(dpr, dpr)
          this.drawChartContent(ctx, res[0].width)
        }
      })
      return
      // #endif
      this.drawChartContent(ctx, this.canvasSize, this.canvasSize)
    },
    drawChartContent(ctx, canvasSize) {
      const centerX = canvasSize / 2
      const centerY = canvasSize / 2
      const radius = canvasSize / 2 - 20
      const lineWidth = 20
      
      // 清空画布
      ctx.clearRect(0, 0, canvasSize, canvasSize)
      
      // 绘制背景圆环
      // #ifdef MP-WEIXIN || MP-ALIPAY || MP-BAIDU || MP-TOUTIAO || MP-QQ
      ctx.setStrokeStyle('#e0e0e0')
      ctx.setLineWidth(lineWidth)
      // #endif
      // #ifdef H5 || APP-PLUS
      ctx.strokeStyle = '#e0e0e0'
      ctx.lineWidth = lineWidth
      // #endif
      ctx.beginPath()
      ctx.arc(centerX, centerY, radius, 0, 2 * Math.PI)
      ctx.stroke()
      
      // 绘制进度圆环
      const percentage = Math.min(Math.max(this.value, 0), 100) / 100
      const startAngle = -Math.PI / 2
      const endAngle = startAngle + 2 * Math.PI * percentage
      
      // #ifdef MP-WEIXIN || MP-ALIPAY || MP-BAIDU || MP-TOUTIAO || MP-QQ
      ctx.setStrokeStyle(this.color)
      ctx.setLineWidth(lineWidth)
      ctx.setLineCap('round')
      // #endif
      // #ifdef H5 || APP-PLUS
      ctx.strokeStyle = this.color
      ctx.lineWidth = lineWidth
      ctx.lineCap = 'round'
      // #endif
      ctx.beginPath()
      ctx.arc(centerX, centerY, radius, startAngle, endAngle)
      ctx.stroke()
      
      // #ifdef MP-WEIXIN || MP-ALIPAY || MP-BAIDU || MP-TOUTIAO || MP-QQ
      ctx.draw()
      // #endif
      // #ifdef H5 || APP-PLUS
      // H5和APP不需要draw
      // #endif
    }
  }
}
</script>

<style scoped>
.ring-chart-container {
  position: relative;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  width: 100%;
  height: 100%;
}

.ring-chart-canvas {
  position: absolute;
  top: 0;
  left: 0;
}

.ring-chart-center {
  position: relative;
  z-index: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-top: 20rpx;
}

.ring-chart-value {
  font-size: 48rpx;
  font-weight: bold;
  color: #0e9d60;
}

.ring-chart-label {
  margin-top: 20rpx;
  position: relative;
  z-index: 1;
}

.ring-chart-label text {
  font-size: 28rpx;
  color: #666666;
}
</style>


