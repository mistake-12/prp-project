<template>
  <view class="heatmap-container" :id="containerId">
    <canvas 
      :canvas-id="canvasId" 
      :id="canvasId"
      class="heatmap-canvas"
      :style="{ width: canvasSize + 'px', height: canvasSize + 'px' }"
    ></canvas>
  </view>
</template>

<script>
export default {
  name: 'BodyHeatmap',
  props: {
    data: {
      type: Object,
      default: () => ({
        chest: 85,
        abdomen: 70,
        leftArm: 60,
        rightArm: 60,
        leftLeg: 55,
        rightLeg: 55,
        head: 50,
        back: 75
      })
    },
    size: {
      type: Number,
      default: 300
    }
  },
  data() {
    // 使用更唯一的ID生成方式
    const uniqueId = 'heatmap_' + Math.random().toString(36).substr(2, 9) + '_' + Date.now() + '_' + Math.random().toString(36).substr(2, 5)
    return {
      containerId: 'heatmapContainer_' + uniqueId,
      canvasId: 'heatmapCanvas_' + uniqueId,
      canvasSize: 300
    }
  },
  mounted() {
    this.canvasSize = this.size
    this.$nextTick(() => {
      this.updateCanvasSize()
    })
  },
  watch: {
    data: {
      deep: true,
      handler() {
        this.$nextTick(() => {
          this.drawHeatmap()
        })
      }
    },
    size() {
      this.canvasSize = this.size
      this.$nextTick(() => {
        this.updateCanvasSize()
      })
    }
  },
  methods: {
    updateCanvasSize() {
      const query = uni.createSelectorQuery().in(this)
      query.select('#' + this.containerId).boundingClientRect((rect) => {
        if (rect) {
          this.canvasSize = Math.min(rect.width, rect.height) || this.size
          this.$nextTick(() => {
            this.drawHeatmap()
          })
        }
      }).exec()
    },
    drawHeatmap() {
      const ctx = uni.createCanvasContext(this.canvasId, this)
      const size = this.canvasSize
      const centerX = size / 2
      const centerY = size / 2
      
      ctx.clearRect(0, 0, size, size)
      
      // 绘制背景
      ctx.setFillStyle('rgba(18, 67, 53, 1)')
      ctx.fillRect(0, 0, size, size)
      
      // 定义身体部位的位置和大小（简化的人体正面轮廓）
      const bodyParts = {
        head: { x: centerX, y: size * 0.15, width: size * 0.25, height: size * 0.15, value: this.data.head || 50 },
        chest: { x: centerX, y: size * 0.35, width: size * 0.35, height: size * 0.25, value: this.data.chest || 85 },
        abdomen: { x: centerX, y: size * 0.62, width: size * 0.3, height: size * 0.2, value: this.data.abdomen || 70 },
        leftArm: { x: size * 0.15, y: size * 0.4, width: size * 0.12, height: size * 0.35, value: this.data.leftArm || 60 },
        rightArm: { x: size * 0.73, y: size * 0.4, width: size * 0.12, height: size * 0.35, value: this.data.rightArm || 60 },
        leftLeg: { x: centerX - size * 0.08, y: size * 0.82, width: size * 0.12, height: size * 0.15, value: this.data.leftLeg || 55 },
        rightLeg: { x: centerX + size * 0.08, y: size * 0.82, width: size * 0.12, height: size * 0.15, value: this.data.rightLeg || 55 }
      }
      
      // 绘制身体轮廓（简化）
      ctx.setStrokeStyle('rgba(255, 255, 255, 0.3)')
      ctx.setLineWidth(2)
      
      // 绘制头部
      ctx.beginPath()
      ctx.arc(bodyParts.head.x, bodyParts.head.y + bodyParts.head.height / 2, bodyParts.head.width / 2, 0, 2 * Math.PI)
      ctx.stroke()
      
      // 绘制身体各部位并填充热力图颜色
      Object.keys(bodyParts).forEach(partKey => {
        const part = bodyParts[partKey]
        const intensity = Math.min(Math.max(part.value, 0), 100) // 限制在0-100
        const color = this.getHeatmapColor(intensity)
        
        // 绘制身体部位
        ctx.setFillStyle(color)
        ctx.setGlobalAlpha(0.8)
        
        if (partKey === 'head') {
          ctx.beginPath()
          ctx.arc(part.x, part.y + part.height / 2, part.width / 2, 0, 2 * Math.PI)
          ctx.fill()
        } else if (partKey.includes('Arm')) {
          // 手臂（椭圆形，使用scale变换）
          ctx.save()
          ctx.translate(part.x + part.width / 2, part.y + part.height / 2)
          ctx.scale(1, part.height / part.width)
          ctx.beginPath()
          ctx.arc(0, 0, part.width / 2, 0, 2 * Math.PI)
          ctx.fill()
          ctx.restore()
        } else if (partKey.includes('Leg')) {
          // 腿部（椭圆形，使用scale变换）
          ctx.save()
          ctx.translate(part.x + part.width / 2, part.y + part.height / 2)
          ctx.scale(1, part.height / part.width)
          ctx.beginPath()
          ctx.arc(0, 0, part.width / 2, 0, 2 * Math.PI)
          ctx.fill()
          ctx.restore()
        } else {
          // 躯干（矩形，圆角）
          ctx.beginPath()
          const x = part.x - part.width / 2
          const y = part.y
          const w = part.width
          const h = part.height
          const r = 8
          // 绘制圆角矩形
          ctx.moveTo(x + r, y)
          ctx.lineTo(x + w - r, y)
          ctx.quadraticCurveTo(x + w, y, x + w, y + r)
          ctx.lineTo(x + w, y + h - r)
          ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h)
          ctx.lineTo(x + r, y + h)
          ctx.quadraticCurveTo(x, y + h, x, y + h - r)
          ctx.lineTo(x, y + r)
          ctx.quadraticCurveTo(x, y, x + r, y)
          ctx.closePath()
          ctx.fill()
        }
        
        ctx.setGlobalAlpha(1)
      })
      
      // 绘制身体轮廓线
      this.drawBodyOutline(ctx, size, centerX, centerY)
      
      ctx.draw()
    },
    
    // 获取热力图颜色（从绿色到红色）
    getHeatmapColor(intensity) {
      // intensity: 0-100
      // 0-30: 绿色系
      // 30-60: 黄色系
      // 60-100: 红色系
      
      if (intensity <= 30) {
        const ratio = intensity / 30
        const r = Math.round(ratio * 100)
        const g = 200
        const b = Math.round(100 + ratio * 100)
        return `rgb(${r}, ${g}, ${b})`
      } else if (intensity <= 60) {
        const ratio = (intensity - 30) / 30
        const r = Math.round(100 + ratio * 155)
        const g = 200
        const b = Math.round(200 - ratio * 200)
        return `rgb(${r}, ${g}, ${b})`
      } else {
        const ratio = (intensity - 60) / 40
        const r = 255
        const g = Math.round(200 - ratio * 200)
        const b = 0
        return `rgb(${r}, ${g}, ${b})`
      }
    },
    
    // 绘制身体轮廓
    drawBodyOutline(ctx, size, centerX, centerY) {
      ctx.setStrokeStyle('rgba(255, 255, 255, 0.5)')
      ctx.setLineWidth(2)
      ctx.setFillStyle('transparent')
      
      // 头部
      ctx.beginPath()
      ctx.arc(centerX, size * 0.225, size * 0.125, 0, 2 * Math.PI)
      ctx.stroke()
      
      // 躯干
      ctx.beginPath()
      ctx.moveTo(centerX - size * 0.15, size * 0.3)
      ctx.lineTo(centerX - size * 0.175, size * 0.8)
      ctx.lineTo(centerX - size * 0.06, size * 0.8)
      ctx.lineTo(centerX - size * 0.06, size * 0.6)
      ctx.lineTo(centerX + size * 0.06, size * 0.6)
      ctx.lineTo(centerX + size * 0.06, size * 0.8)
      ctx.lineTo(centerX + size * 0.175, size * 0.8)
      ctx.lineTo(centerX + size * 0.15, size * 0.3)
      ctx.closePath()
      ctx.stroke()
      
      // 左臂（使用scale变换绘制椭圆）
      ctx.save()
      ctx.translate(size * 0.21, size * 0.575)
      ctx.scale(1, size * 0.175 / (size * 0.06))
      ctx.beginPath()
      ctx.arc(0, 0, size * 0.06, 0, 2 * Math.PI)
      ctx.stroke()
      ctx.restore()
      
      // 右臂
      ctx.save()
      ctx.translate(size * 0.79, size * 0.575)
      ctx.scale(1, size * 0.175 / (size * 0.06))
      ctx.beginPath()
      ctx.arc(0, 0, size * 0.06, 0, 2 * Math.PI)
      ctx.stroke()
      ctx.restore()
      
      // 左腿
      ctx.save()
      ctx.translate(centerX - size * 0.04, size * 0.895)
      ctx.scale(1, size * 0.075 / (size * 0.06))
      ctx.beginPath()
      ctx.arc(0, 0, size * 0.06, 0, 2 * Math.PI)
      ctx.stroke()
      ctx.restore()
      
      // 右腿
      ctx.save()
      ctx.translate(centerX + size * 0.04, size * 0.895)
      ctx.scale(1, size * 0.075 / (size * 0.06))
      ctx.beginPath()
      ctx.arc(0, 0, size * 0.06, 0, 2 * Math.PI)
      ctx.stroke()
      ctx.restore()
    }
  }
}
</script>

<style scoped>
.heatmap-container {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.heatmap-canvas {
  width: 100%;
  height: 100%;
  display: block;
}
</style>

