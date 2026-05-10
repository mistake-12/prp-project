<template>
  <view class="ucharts-container">
    <!-- 如果uCharts已安装，使用uCharts -->
    <!-- #ifdef MP-WEIXIN || H5 || APP-PLUS -->
    <qiun-data-charts 
      v-if="hasUcharts"
      type="area"
      :opts="opts"
      :chartData="chartData"
      :canvasId="canvasId"
      :canvas2d="canvas2d"
      :inScrollView="inScrollView"
    />
    <!-- #endif -->
    <!-- 如果uCharts未安装，使用canvas绘制 -->
    <view v-else class="fallback-chart">
      <canvas 
        canvas-id="areaChart" 
        id="areaChart"
        class="chart-canvas"
        :style="{ width: '100%', height: '400rpx' }"
      ></canvas>
    </view>
  </view>
</template>

<script>
export default {
  name: 'UchartsArea',
  props: {
    data: {
      type: Array,
      default: () => []
    },
    colors: {
      type: Array,
      default: () => ['#4A90E2', '#50C878', '#FF8C42']
    }
  },
  data() {
    return {
      hasUcharts: false,
      canvasId: 'areaChart',
      canvas2d: true,
      inScrollView: false,
      opts: {
        color: ['#4A90E2', '#50C878', '#FF8C42'],
        padding: [15, 15, 0, 15],
        enableScroll: false,
        legend: {
          show: true,
          position: 'top',
          lineHeight: 25,
          itemGap: 10,
          fontSize: 12,
          color: '#333333'
        },
        xAxis: {
          disableGrid: false,
          gridType: 'dash',
          dashLength: 4,
          gridColor: '#f0f0f0',
          fontColor: '#666666',
          fontSize: 10,
          data: []
        },
        yAxis: {
          gridType: 'dash',
          dashLength: 4,
          gridColor: '#f0f0f0',
          splitNumber: 5,
          min: 0,
          max: 100,
          format: '',
          fontColor: '#666666',
          fontSize: 10
        },
        extra: {
          area: {
            type: 'curve',
            opacity: 0.3,
            addLine: true,
            width: 2,
            activeWidth: 3
          },
          tooltip: {
            showBox: true,
            showArrow: true,
            showCategory: false,
            borderRadius: 0,
            borderWidth: 0,
            borderColor: '#000000',
            bgColor: '#000000',
            gridType: 'solid',
            dashLength: 4,
            gridColor: '#cccccc',
            fontColor: '#FFFFFF',
            splitLine: true,
            horizentalLine: false,
            xAxisLabel: false,
            yAxisLabel: false,
            labelBgColor: '#000000',
            labelFontColor: '#FFFFFF'
          }
        }
      },
      chartData: {}
    }
  },
  watch: {
    data: {
      deep: true,
      handler(newVal) {
        this.updateChartData(newVal)
      },
      immediate: true
    }
  },
  mounted() {
    this.checkUcharts()
    this.updateChartData(this.data)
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
      // 使用canvas绘制图表（备用方案）
      const ctx = uni.createCanvasContext('areaChart', this)
      const width = 600
      const height = 300
      const padding = 40
      const chartWidth = width - padding * 2
      const chartHeight = height - padding * 2
      
      // 绘制背景
      ctx.setFillStyle('#ffffff')
      ctx.fillRect(0, 0, width, height)
      
      // 绘制坐标轴和网格
      ctx.setStrokeStyle('#e0e0e0')
      ctx.setLineWidth(1)
      
      // X轴
      ctx.beginPath()
      ctx.moveTo(padding, height - padding)
      ctx.lineTo(width - padding, height - padding)
      ctx.stroke()
      
      // Y轴
      ctx.beginPath()
      ctx.moveTo(padding, padding)
      ctx.lineTo(padding, height - padding)
      ctx.stroke()
      
      // 绘制数据
      const colors = this.colors || ['#4A90E2', '#50C878', '#FF8C42']
      const data = this.data || []
      
      data.forEach((series, seriesIndex) => {
        if (!series.values || series.values.length === 0) return
        
        const color = colors[seriesIndex % colors.length]
        ctx.setStrokeStyle(color)
        ctx.setFillStyle(color)
        ctx.setLineWidth(2)
        
        const points = series.values.map((value, index) => {
          const x = padding + (chartWidth / (series.values.length - 1)) * index
          const y = height - padding - (chartHeight / 100) * value
          return { x, y }
        })
        
        // 绘制面积
        ctx.beginPath()
        ctx.moveTo(points[0].x, height - padding)
        points.forEach(point => ctx.lineTo(point.x, point.y))
        ctx.lineTo(points[points.length - 1].x, height - padding)
        ctx.closePath()
        ctx.setGlobalAlpha(0.3)
        ctx.fill()
        ctx.setGlobalAlpha(1)
        
        // 绘制线条
        ctx.beginPath()
        ctx.moveTo(points[0].x, points[0].y)
        points.forEach(point => ctx.lineTo(point.x, point.y))
        ctx.stroke()
      })
      
      ctx.draw()
    },
    updateChartData(data) {
      if (!data || data.length === 0) {
        this.chartData = {
          categories: [],
          series: []
        }
        return
      }
      
      // 生成X轴数据（0-36，间隔3）
      const categories = []
      for (let i = 0; i <= 36; i += 3) {
        categories.push(i.toString())
      }
      
      // 转换数据格式
      const series = data.map((item, index) => {
        return {
          name: item.name || `用户${index + 1}`,
          data: item.values || []
        }
      })
      
      this.chartData = {
        categories: categories,
        series: series
      }
      
      // 更新颜色
      if (this.colors && this.colors.length > 0) {
        this.opts.color = this.colors
      }
    }
  }
}
</script>

<style scoped>
.ucharts-container {
  width: 100%;
  height: 100%;
}
</style>

