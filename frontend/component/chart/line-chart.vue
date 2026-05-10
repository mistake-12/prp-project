<template>
  <view class="line-chart-container" :id="containerId">
    <canvas 
      :canvas-id="canvasId" 
      :id="canvasId"
      class="chart-canvas"
      :style="{ width: canvasWidth + 'px', height: canvasHeight + 'px' }"
    ></canvas>
  </view>
</template>

<script>
export default {
  name: 'LineChart',
  props: {
    data: {
      type: Array,
      default: () => []
    },
    color: {
      type: String,
      default: '#0e9d60'
    },
    yMin: {
      type: Number,
      default: 0
    },
    yMax: {
      type: Number,
      default: 100
    },
    showArea: {
      type: Boolean,
      default: false
    }
  },
  data() {
    // 使用更唯一的ID生成方式
    const uniqueId = 'line_' + Math.random().toString(36).substr(2, 9) + '_' + Date.now() + '_' + Math.random().toString(36).substr(2, 5)
    return {
      containerId: 'lineContainer_' + uniqueId,
      canvasId: 'lineChart_' + uniqueId,
      canvasWidth: 600,
      canvasHeight: 300,
      resizeTimer: null
    }
  },
  mounted() {
    this.initChart()
    this.bindResize()
  },
  beforeDestroy() {
    this.unbindResize()
    if (this.resizeTimer) {
      clearTimeout(this.resizeTimer)
    }
  },
  watch: {
    data: {
      deep: true,
      handler() {
        this.$nextTick(() => {
          this.drawChart()
        })
      }
    }
  },
  methods: {
    initChart() {
      this.$nextTick(() => {
        this.updateCanvasSize()
      })
    },
    updateCanvasSize() {
      const query = uni.createSelectorQuery().in(this)
      query.select('#' + this.containerId).boundingClientRect((rect) => {
        if (rect) {
          this.canvasWidth = rect.width || 600
          this.canvasHeight = rect.height || 300
          this.$nextTick(() => {
            this.drawChart()
          })
        }
      }).exec()
    },
    bindResize() {
      if (typeof window !== 'undefined') {
        window.addEventListener('resize', this.handleResize)
      }
    },
    unbindResize() {
      if (typeof window !== 'undefined') {
        window.removeEventListener('resize', this.handleResize)
      }
    },
    handleResize() {
      if (this.resizeTimer) {
        clearTimeout(this.resizeTimer)
      }
      this.resizeTimer = setTimeout(() => {
        this.updateCanvasSize()
      }, 300)
    },
    drawChart() {
      const ctx = uni.createCanvasContext(this.canvasId, this)
      const { canvasWidth, canvasHeight } = this
      const padding = { top: 20, right: 20, bottom: 40, left: 50 }
      const chartWidth = canvasWidth - padding.left - padding.right
      const chartHeight = canvasHeight - padding.top - padding.bottom
      
      ctx.clearRect(0, 0, canvasWidth, canvasHeight)
      
      // 绘制背景
      ctx.setFillStyle('rgba(18, 67, 53, 1)')
      ctx.fillRect(0, 0, canvasWidth, canvasHeight)
      
      // 绘制网格线
      ctx.setStrokeStyle('rgba(255, 255, 255, 0.1)')
      ctx.setLineWidth(1)
      
      // 水平网格线
      const gridLines = 5
      for (let i = 0; i <= gridLines; i++) {
        const y = padding.top + (chartHeight / gridLines) * i
        ctx.beginPath()
        ctx.moveTo(padding.left, y)
        ctx.lineTo(canvasWidth - padding.right, y)
        ctx.stroke()
      }
      
      // 垂直网格线
      const dataLength = this.data && this.data.length > 0 ? this.data.length : 10
      const verticalGrids = Math.min(dataLength - 1, 10)
      for (let i = 0; i <= verticalGrids; i++) {
        const x = padding.left + (chartWidth / verticalGrids) * i
        ctx.beginPath()
        ctx.moveTo(x, padding.top)
        ctx.lineTo(x, canvasHeight - padding.bottom)
        ctx.stroke()
      }
      
      // 绘制坐标轴
      ctx.setStrokeStyle('rgba(255, 255, 255, 0.3)')
      ctx.setLineWidth(1)
      
      // X轴
      ctx.beginPath()
      ctx.moveTo(padding.left, canvasHeight - padding.bottom)
      ctx.lineTo(canvasWidth - padding.right, canvasHeight - padding.bottom)
      ctx.stroke()
      
      // Y轴
      ctx.beginPath()
      ctx.moveTo(padding.left, padding.top)
      ctx.lineTo(padding.left, canvasHeight - padding.bottom)
      ctx.stroke()
      
      // 绘制Y轴标签
      ctx.setFillStyle('rgba(255, 255, 255, 0.7)')
      ctx.setFontSize(10)
      const yLabels = 5
      for (let i = 0; i <= yLabels; i++) {
        const value = this.yMax - (this.yMax - this.yMin) / yLabels * i
        const y = padding.top + (chartHeight / yLabels) * i
        const labelText = value.toFixed(0)
        ctx.fillText(labelText, padding.left - 35, y + 3)
      }
      
      // 绘制X轴标签
      const xLabelCount = Math.min(dataLength, 10)
      for (let i = 0; i <= xLabelCount; i++) {
        const x = padding.left + (chartWidth / xLabelCount) * i
        const labelValue = Math.round((i / xLabelCount) * dataLength)
        const labelText = labelValue.toString()
        ctx.fillText(labelText, x - 5, canvasHeight - padding.bottom + 15)
      }
      
      // 绘制数据
      if (this.data && this.data.length > 0) {
        const color = this.color || '#0e9d60'
        
        const points = this.data.map((value, index) => {
          const x = padding.left + (chartWidth / (this.data.length - 1)) * index
          const normalizedValue = (value - this.yMin) / (this.yMax - this.yMin)
          const y = canvasHeight - padding.bottom - chartHeight * normalizedValue
          return { x, y, value }
        })
        
        // 绘制面积（如果启用）
        if (this.showArea) {
          ctx.setFillStyle(color)
          ctx.setGlobalAlpha(0.3)
          ctx.beginPath()
          ctx.moveTo(points[0].x, canvasHeight - padding.bottom)
          points.forEach(point => {
            ctx.lineTo(point.x, point.y)
          })
          ctx.lineTo(points[points.length - 1].x, canvasHeight - padding.bottom)
          ctx.closePath()
          ctx.fill()
          ctx.setGlobalAlpha(1)
        }
        
        // 绘制线条
        ctx.setStrokeStyle(color)
        ctx.setLineWidth(2)
        ctx.beginPath()
        ctx.moveTo(points[0].x, points[0].y)
        points.forEach(point => {
          ctx.lineTo(point.x, point.y)
        })
        ctx.stroke()
        
        // 绘制数据点
        ctx.setFillStyle(color)
        points.forEach(point => {
          ctx.beginPath()
          ctx.arc(point.x, point.y, 3, 0, 2 * Math.PI)
          ctx.fill()
        })
      }
      
      ctx.draw()
    }
  }
}
</script>

<style scoped>
.line-chart-container {
  width: 100%;
  height: 100%;
  position: relative;
}

.chart-canvas {
  width: 100%;
  height: 100%;
  display: block;
}
</style>

