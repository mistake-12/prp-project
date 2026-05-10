<template>
  <view class="responsive-chart-container" :id="containerId">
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
  name: 'ResponsiveAreaChart',
  props: {
    data: {
      type: Array,
      default: () => []
    },
    color: {
      type: String,
      default: '#0e9d60'
    },
    title: {
      type: String,
      default: ''
    },
    yMin: {
      type: Number,
      default: 0
    },
    yMax: {
      type: Number,
      default: 100
    },
    // 完整数据源（用于自适应采样）
    fullData: {
      type: Array,
      default: () => []
    }
  },
  data() {
    // 使用更唯一的ID生成方式，避免多个实例ID冲突
    const uniqueId = 'main_' + Math.random().toString(36).substr(2, 9) + '_' + Date.now() + '_' + Math.random().toString(36).substr(2, 5)
    return {
      containerId: 'mainContainer_' + uniqueId,
      canvasId: 'mainChart_' + uniqueId,
      canvasWidth: 600,
      canvasHeight: 300,
      resizeTimer: null,
      displayData: [], // 实际显示的数据
      xAxisMax: 36 // X轴最大值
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
          const systemInfo = uni.getSystemInfoSync()
          const pixelRatio = systemInfo.pixelRatio || 1
          
          // 获取容器实际宽度，减去padding
          const containerWidth = rect.width || 600
          const containerHeight = rect.height || 300
          
          const oldWidth = this.canvasWidth
          this.canvasWidth = containerWidth
          this.canvasHeight = containerHeight || 300
          
          // 如果宽度变化，更新显示数据
          if (oldWidth !== containerWidth) {
            this.updateDisplayData()
          } else {
            this.$nextTick(() => {
              this.drawChart()
            })
          }
        }
      }).exec()
    },
    // 根据容器宽度更新显示的数据
    updateDisplayData() {
      // 使用fullData（如果提供）或data作为数据源
      const sourceData = this.fullData && this.fullData.length > 0 ? this.fullData : this.data
      
      if (!sourceData || sourceData.length === 0) {
        this.displayData = []
        this.xAxisMax = 36
        this.$nextTick(() => {
          this.drawChart()
        })
        return
      }
      
      // 根据容器宽度计算需要显示的数据点数量
      // 每个数据点大约需要25-35px宽度（包括间距），确保图表填满
      const optimalPointWidth = 30 // 最佳点间距
      const chartWidth = this.canvasWidth - 70 // 减去左右padding (50+20)
      
      // 计算理想的数据点数量（确保填满容器）
      const idealPoints = Math.max(10, Math.ceil(chartWidth / optimalPointWidth))
      
      // 确定实际显示的数据点数量
      let displayPoints = idealPoints
      
      // 如果数据源少于需要的点数，通过插值扩展数据
      if (sourceData.length < displayPoints) {
        // 使用线性插值扩展数据
        this.displayData = this.interpolateData(sourceData, displayPoints)
        // X轴最大值根据原始数据的时间范围扩展
        // 假设原始数据覆盖0-100的时间范围，按比例扩展
        const timeScale = displayPoints / sourceData.length
        this.xAxisMax = Math.ceil(100 * timeScale)
      } else if (sourceData.length === displayPoints) {
        // 数据点数量刚好，直接使用
        this.displayData = [...sourceData]
        this.xAxisMax = 100 // 使用原始时间范围
      } else {
        // 从完整数据中均匀采样
        const step = sourceData.length / displayPoints
        this.displayData = []
        for (let i = 0; i < displayPoints; i++) {
          const index = Math.round(i * step)
          this.displayData.push(sourceData[Math.min(index, sourceData.length - 1)])
        }
        // X轴最大值保持原始时间范围
        this.xAxisMax = 100
      }
      
      this.$nextTick(() => {
        this.drawChart()
      })
    },
    
    // 线性插值扩展数据
    interpolateData(sourceData, targetLength) {
      if (sourceData.length === 0) return []
      if (sourceData.length === 1) {
        // 如果只有一个数据点，重复它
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
          // 正好在数据点上
          result.push(sourceData[lowerIndex])
        } else {
          // 在两个数据点之间，进行线性插值
          const lowerValue = sourceData[lowerIndex]
          const upperValue = sourceData[upperIndex]
          const interpolatedValue = lowerValue + (upperValue - lowerValue) * fraction
          result.push(Math.round(interpolatedValue))
        }
      }
      
      return result
    },
    
    // 计算X轴标签间隔
    calculateLabelInterval(maxValue, chartWidth) {
      // 每个标签至少需要60px宽度
      const minLabelWidth = 60
      const maxLabels = Math.floor(chartWidth / minLabelWidth)
      
      // 计算合适的间隔，使标签数量在合理范围内
      if (maxLabels <= 0) return maxValue
      
      // 尝试不同的间隔值（3, 5, 10, 15, 20, 30等）
      const intervals = [3, 5, 10, 15, 20, 30, 50]
      for (const interval of intervals) {
        const labelCount = Math.ceil(maxValue / interval)
        if (labelCount <= maxLabels && labelCount >= 3) {
          return interval
        }
      }
      
      // 如果都不合适，使用动态计算的间隔
      return Math.ceil(maxValue / maxLabels)
    },
    
    bindResize() {
      // 监听窗口大小变化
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
      // 防抖处理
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
      
      // 清空画布
      ctx.clearRect(0, 0, canvasWidth, canvasHeight)
      
      // 绘制背景 - 使用深绿色背景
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
      
      // 垂直网格线（根据实际显示的数据点数量）
      const dataLength = this.displayData && this.displayData.length > 0 ? this.displayData.length : 13
      const verticalGrids = Math.min(dataLength - 1, Math.max(6, Math.floor(dataLength / 3)))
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
      
      // 绘制X轴标签（根据X轴最大值动态调整）
      // 计算合适的标签间隔，确保标签不会太密集
      const labelInterval = this.calculateLabelInterval(this.xAxisMax, chartWidth)
      const xLabelCount = Math.ceil(this.xAxisMax / labelInterval)
      
      for (let i = 0; i <= xLabelCount; i++) {
        const labelValue = i * labelInterval
        if (labelValue > this.xAxisMax) break
        
        const x = padding.left + (chartWidth / this.xAxisMax) * labelValue
        const labelText = labelValue.toString()
        ctx.fillText(labelText, x - 8, canvasHeight - padding.bottom + 15)
      }
      
      // 绘制数据
      if (this.displayData && this.displayData.length > 0) {
        const color = this.color || '#0e9d60'
        
        // 绘制面积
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
.responsive-chart-container {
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

