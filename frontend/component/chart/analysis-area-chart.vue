<template>
  <view class="analysis-chart-container" :id="containerId">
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
  name: 'AnalysisAreaChart',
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
    fullData: {
      type: Array,
      default: () => []
    }
  },
  data() {
    // 使用更唯一的ID生成方式
    const uniqueId = 'analysis_' + Math.random().toString(36).substr(2, 9) + '_' + Date.now()
    return {
      containerId: 'analysisContainer_' + uniqueId,
      canvasId: 'analysisChart_' + uniqueId,
      canvasWidth: 600,
      canvasHeight: 300,
      resizeTimer: null,
      displayData: [],
      xAxisMax: 36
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
        this.updateDisplayData()
      }
    },
    fullData: {
      deep: true,
      handler() {
        this.updateDisplayData()
      }
    },
    canvasWidth: {
      handler() {
        this.updateDisplayData()
      }
    }
  },
  methods: {
    initChart() {
      this.$nextTick(() => {
        this.updateCanvasSize()
        this.updateDisplayData()
      })
    },
    updateCanvasSize() {
      const query = uni.createSelectorQuery().in(this)
      query.select('#' + this.containerId).boundingClientRect((rect) => {
        if (rect) {
          const oldWidth = this.canvasWidth
          this.canvasWidth = rect.width || 600
          this.canvasHeight = rect.height || 300
          
          if (oldWidth !== this.canvasWidth) {
            this.updateDisplayData()
          } else {
            this.$nextTick(() => {
              this.drawChart()
            })
          }
        }
      }).exec()
    },
    updateDisplayData() {
      const sourceData = this.fullData && this.fullData.length > 0 ? this.fullData : this.data
      
      if (!sourceData || sourceData.length === 0) {
        this.displayData = []
        this.xAxisMax = 36
        this.$nextTick(() => {
          this.drawChart()
        })
        return
      }
      
      const optimalPointWidth = 30
      const chartWidth = this.canvasWidth - 70
      const idealPoints = Math.max(10, Math.ceil(chartWidth / optimalPointWidth))
      let displayPoints = idealPoints
      
      if (sourceData.length < displayPoints) {
        this.displayData = this.interpolateData(sourceData, displayPoints)
        const timeScale = displayPoints / sourceData.length
        this.xAxisMax = Math.ceil(100 * timeScale)
      } else if (sourceData.length === displayPoints) {
        this.displayData = [...sourceData]
        this.xAxisMax = 100
      } else {
        const step = sourceData.length / displayPoints
        this.displayData = []
        for (let i = 0; i < displayPoints; i++) {
          const index = Math.round(i * step)
          this.displayData.push(sourceData[Math.min(index, sourceData.length - 1)])
        }
        this.xAxisMax = 100
      }
      
      this.$nextTick(() => {
        this.drawChart()
      })
    },
    interpolateData(sourceData, targetLength) {
      if (sourceData.length === 0) return []
      if (sourceData.length === 1) {
        return new Array(targetLength).fill(sourceData[0])
      }
      
      const result = []
      const sourceLength = sourceData.length
      const ratio = (sourceLength - 1) / (targetLength - 1)
      
      for (let i = 0; i < targetLength; i++) {
        const sourceIndex = i * ratio
        const lowerIndex = Math.floor(sourceIndex)
        const upperIndex = Math.min(Math.ceil(sourceIndex), sourceLength - 1)
        const fraction = sourceIndex - lowerIndex
        
        if (lowerIndex === upperIndex) {
          result.push(sourceData[lowerIndex])
        } else {
          const lowerValue = sourceData[lowerIndex]
          const upperValue = sourceData[upperIndex]
          const interpolatedValue = lowerValue + (upperValue - lowerValue) * fraction
          result.push(Math.round(interpolatedValue))
        }
      }
      
      return result
    },
    calculateLabelInterval(maxValue, chartWidth) {
      const minLabelWidth = 60
      const maxLabels = Math.floor(chartWidth / minLabelWidth)
      
      if (maxLabels <= 0) return maxValue
      
      const intervals = [3, 5, 10, 15, 20, 30, 50]
      for (const interval of intervals) {
        const labelCount = Math.ceil(maxValue / interval)
        if (labelCount <= maxLabels && labelCount >= 3) {
          return interval
        }
      }
      
      return Math.ceil(maxValue / maxLabels)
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
      
      ctx.setFillStyle('rgba(18, 67, 53, 1)')
      ctx.fillRect(0, 0, canvasWidth, canvasHeight)
      
      ctx.setStrokeStyle('rgba(255, 255, 255, 0.1)')
      ctx.setLineWidth(1)
      
      const gridLines = 5
      for (let i = 0; i <= gridLines; i++) {
        const y = padding.top + (chartHeight / gridLines) * i
        ctx.beginPath()
        ctx.moveTo(padding.left, y)
        ctx.lineTo(canvasWidth - padding.right, y)
        ctx.stroke()
      }
      
      const dataLength = this.displayData && this.displayData.length > 0 ? this.displayData.length : 13
      const verticalGrids = Math.min(dataLength - 1, Math.max(6, Math.floor(dataLength / 3)))
      for (let i = 0; i <= verticalGrids; i++) {
        const x = padding.left + (chartWidth / verticalGrids) * i
        ctx.beginPath()
        ctx.moveTo(x, padding.top)
        ctx.lineTo(x, canvasHeight - padding.bottom)
        ctx.stroke()
      }
      
      ctx.setStrokeStyle('rgba(255, 255, 255, 0.3)')
      ctx.setLineWidth(1)
      
      ctx.beginPath()
      ctx.moveTo(padding.left, canvasHeight - padding.bottom)
      ctx.lineTo(canvasWidth - padding.right, canvasHeight - padding.bottom)
      ctx.stroke()
      
      ctx.beginPath()
      ctx.moveTo(padding.left, padding.top)
      ctx.lineTo(padding.left, canvasHeight - padding.bottom)
      ctx.stroke()
      
      ctx.setFillStyle('rgba(255, 255, 255, 0.7)')
      ctx.setFontSize(10)
      const yLabels = 5
      for (let i = 0; i <= yLabels; i++) {
        const value = this.yMax - (this.yMax - this.yMin) / yLabels * i
        const y = padding.top + (chartHeight / yLabels) * i
        const labelText = value.toFixed(0)
        ctx.fillText(labelText, padding.left - 35, y + 3)
      }
      
      const labelInterval = this.calculateLabelInterval(this.xAxisMax, chartWidth)
      const xLabelCount = Math.ceil(this.xAxisMax / labelInterval)
      
      for (let i = 0; i <= xLabelCount; i++) {
        const labelValue = i * labelInterval
        if (labelValue > this.xAxisMax) break
        
        const x = padding.left + (chartWidth / this.xAxisMax) * labelValue
        const labelText = labelValue.toString()
        ctx.fillText(labelText, x - 8, canvasHeight - padding.bottom + 15)
      }
      
      if (this.displayData && this.displayData.length > 0) {
        const color = this.color || '#0e9d60'
        
        ctx.setFillStyle(color)
        ctx.setGlobalAlpha(0.3)
        ctx.beginPath()
        
        const points = this.displayData.map((value, index) => {
          const x = padding.left + (chartWidth / (this.displayData.length - 1)) * index
          const normalizedValue = (value - this.yMin) / (this.yMax - this.yMin)
          const y = canvasHeight - padding.bottom - chartHeight * normalizedValue
          return { x, y, value }
        })
        
        ctx.moveTo(points[0].x, canvasHeight - padding.bottom)
        points.forEach(point => {
          ctx.lineTo(point.x, point.y)
        })
        ctx.lineTo(points[points.length - 1].x, canvasHeight - padding.bottom)
        ctx.closePath()
        ctx.fill()
        ctx.setGlobalAlpha(1)
        
        ctx.setStrokeStyle(color)
        ctx.setLineWidth(2)
        ctx.beginPath()
        ctx.moveTo(points[0].x, points[0].y)
        points.forEach(point => {
          ctx.lineTo(point.x, point.y)
        })
        ctx.stroke()
        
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
.analysis-chart-container {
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



