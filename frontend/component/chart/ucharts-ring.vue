<template>
  <view class="ucharts-ring-container">
    <!-- 如果uCharts已安装，使用uCharts -->
    <!-- #ifdef MP-WEIXIN || H5 || APP-PLUS -->
    <qiun-data-charts 
      v-if="hasUcharts"
      type="ring"
      :opts="opts"
      :chartData="chartData"
      :canvasId="canvasId"
      :canvas2d="canvas2d"
      :inScrollView="inScrollView"
    />
    <!-- #endif -->
    <!-- 如果uCharts未安装，使用canvas绘制 -->
    <canvas 
      v-else
      canvas-id="ringChart" 
      id="ringChart"
      class="ring-chart-canvas"
      :style="{ width: '200px', height: '200px' }"
    ></canvas>
    <view class="ring-center-content">
      <text class="ring-value">{{ value }}%</text>
      <text class="ring-label">{{ label }}</text>
    </view>
  </view>
</template>

<script>
export default {
  name: 'UchartsRing',
  props: {
    value: {
      type: Number,
      default: 82
    },
    label: {
      type: String,
      default: '中度放松'
    },
    color: {
      type: String,
      default: '#0e9d60'
    }
  },
  data() {
    return {
      hasUcharts: false,
      canvasId: 'ringChart',
      canvas2d: true,
      inScrollView: false,
      opts: {
        color: ['#0e9d60', '#e0e0e0'],
        padding: [5, 5, 5, 5],
        dataLabel: false,
        enableScroll: false,
        legend: {
          show: false
        },
        extra: {
          ring: {
            ringWidth: 20,
            activeWidth: 25,
            activeOpacity: 1,
            inactiveOpacity: 0.3
          },
          pie: {
            offsetAngle: -90,
            labelWidth: 15,
            border: true,
            borderWidth: 3,
            borderColor: '#FFFFFF'
          }
        }
      },
      chartData: {}
    }
  },
  watch: {
    value: {
      handler(newVal) {
        this.updateChartData(newVal)
      },
      immediate: true
    },
    color: {
      handler(newVal) {
        this.opts.color = [newVal, '#e0e0e0']
      },
      immediate: true
    }
  },
  mounted() {
    this.checkUcharts()
    this.updateChartData(this.value)
    if (!this.hasUcharts) {
      this.$nextTick(() => {
        this.drawCanvasChart()
      })
    }
  },
  methods: {
    checkUcharts() {
      // 检查uCharts是否可用
      try {
        // #ifdef MP-WEIXIN || H5 || APP-PLUS
        if (typeof qiun !== 'undefined' || this.$options.components['qiun-data-charts']) {
          this.hasUcharts = true
        }
        // #endif
      } catch (e) {
        this.hasUcharts = false
      }
    },
    drawCanvasChart() {
      // 使用canvas绘制环形图（备用方案）
      const ctx = uni.createCanvasContext('ringChart', this)
      const size = 200
      const centerX = size / 2
      const centerY = size / 2
      const radius = size / 2 - 20
      const lineWidth = 20
      
      ctx.clearRect(0, 0, size, size)
      
      // 绘制背景圆环
      ctx.setStrokeStyle('#e0e0e0')
      ctx.setLineWidth(lineWidth)
      ctx.beginPath()
      ctx.arc(centerX, centerY, radius, 0, 2 * Math.PI)
      ctx.stroke()
      
      // 绘制进度圆环
      const percentage = Math.min(Math.max(this.value, 0), 100) / 100
      const startAngle = -Math.PI / 2
      const endAngle = startAngle + 2 * Math.PI * percentage
      
      ctx.setStrokeStyle(this.color)
      ctx.setLineWidth(lineWidth)
      ctx.setLineCap('round')
      ctx.beginPath()
      ctx.arc(centerX, centerY, radius, startAngle, endAngle)
      ctx.stroke()
      
      ctx.draw()
    },
    updateChartData(value) {
      const percentage = Math.min(Math.max(value, 0), 100)
      const remaining = 100 - percentage
      
      this.chartData = {
        series: [
          {
            name: '已完成',
            data: percentage
          },
          {
            name: '未完成',
            data: remaining
          }
        ]
      }
    }
  }
}
</script>

<style scoped>
.ucharts-ring-container {
  position: relative;
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.ring-center-content {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  z-index: 10;
}

.ring-value {
  font-size: 48rpx;
  font-weight: bold;
  color: #0e9d60;
  line-height: 1.2;
}

.ring-label {
  font-size: 28rpx;
  color: #666666;
  margin-top: 10rpx;
}
</style>

