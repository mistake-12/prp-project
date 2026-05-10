<template>
  <view v-if="visible" class="user-card-overlay" @click="handleOverlayClick">
    <view class="user-card-container" @click.stop>
      <view class="user-card-header">
        <text class="user-card-title">用户名片</text>
      </view>
      <view class="user-card-content">
        <view class="user-info-item">
          <text class="info-label">姓名</text>
          <view class="info-value">{{ userInfo.name }}</view>
        </view>
        <view class="user-info-item">
          <text class="info-label">年龄</text>
          <view class="info-value">{{ userInfo.age }}</view>
        </view>
        <view class="user-info-item">
          <text class="info-label">邮箱</text>
          <view class="info-value">{{ userInfo.email }}</view>
        </view>
        <view class="user-info-item">
          <text class="info-label">综合舒适度得分</text>
          <view class="comfort-score">
            <canvas canvas-id="comfortCircle" width="200" height="200" style="width: 200rpx; height: 200rpx;"></canvas>
            <view class="score-text">{{ userInfo.comfortScore }}%</view>
          </view>
        </view>
      </view>
      <view class="user-card-footer">
        <button class="history-btn" @click="openHistory">打开历史记录</button>
      </view>
    </view>
  </view>
</template>

<script>
export default {
  name: 'UserCard',
  props: {
    visible: {
      type: Boolean,
      default: false
    },
    userInfo: {
      type: Object,
      default: () => ({
        name: '',
        age: '',
        email: '',
        comfortScore: 0
      })
    }
  },
  data() {
    return {
      canvasCtx: null
    };
  },
  watch: {
    visible(newVal) {
      if (newVal) {
        this.$nextTick(() => {
          this.drawComfortCircle();
        });
      }
    },
    'userInfo.comfortScore'() {
      if (this.visible) {
        this.drawComfortCircle();
      }
    }
  },
  methods: {
    // 绘制舒适度圆环
    drawComfortCircle() {
      const score = this.userInfo.comfortScore || 0;
      const canvas = uni.createCanvasContext('comfortCircle', this);
      const radius = 40;
      const centerX = 50;
      const centerY = 50;
      const lineWidth = 10;
      const color = '#10c686';
      const bgColor = '#444';
      
      // 清空画布
      canvas.clearRect(0, 0, 200, 200);
      
      // 绘制背景圆环
      canvas.setStrokeStyle(bgColor);
      canvas.setLineWidth(lineWidth);
      canvas.setLineCap('round');
      canvas.beginPath();
      canvas.arc(centerX, centerY, radius, 0, 2 * Math.PI, false);
      canvas.stroke();
      
      // 绘制进度圆环
      const startAngle = -0.5 * Math.PI;
      const endAngle = startAngle + (score / 100) * 2 * Math.PI;
      
      canvas.setStrokeStyle(color);
      canvas.setLineWidth(lineWidth);
      canvas.setLineCap('round');
      canvas.beginPath();
      canvas.arc(centerX, centerY, radius, startAngle, endAngle, false);
      canvas.stroke();
      
      canvas.draw();
    },
    
    // 关闭卡片
    close() {
      this.$emit('close');
    },
    
    // 打开历史记录
    openHistory() {
      // 跳转到历史记录页面
      uni.navigateTo({
        url: '/pages/historicalreport/historicalreport?userId=' + (this.userInfo.id || '')
      });
    },
    
    // 处理遮罩层点击事件
    handleOverlayClick() {
      this.close();
    }
  }
};
</script>

<style scoped>
/* 遮罩层 */
.user-card-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background-color: rgba(0, 0, 0, 0.6);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
  cursor: pointer;
  backdrop-filter: blur(2px);
}

/* 卡片容器 */
.user-card-container {
  width: 90%;
  max-width: 600rpx;
  background-color: #124335;
  border-radius: 12rpx;
  overflow: hidden;
  cursor: default;
  box-sizing: border-box;
  padding: 20rpx;
  box-shadow: 0 4rpx 20rpx rgba(0, 0, 0, 0.5);
}   

/* 卡片头部 */
.user-card-header {
  
  padding-top: 30rpx;
  text-align: center;
}

.user-card-title {
  font-size: 40rpx;
  font-weight: 600;
  color: white;
}

/* 卡片内容 */
.user-card-content {
  padding: 30rpx;
  box-sizing: border-box;
}

/* 用户信息项 */
.user-info-item {
  margin-bottom: 30rpx;
}

.info-label {
  display: block;
  font-size: 28rpx;
  color: white;
  margin-bottom: 10rpx;
}

.info-value {
  width: 100%;
  height: 70rpx;
  background-color: #1e5444;
  border-radius: 10rpx;
  padding: 0 20rpx;
  display: flex;
  align-items: center;
  font-size: 28rpx;
  color: white;
  box-sizing: border-box;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

/* 舒适度得分 */
.comfort-score {
  width: 100%;
  height: 250rpx;
  background-color: #1e5444;
  border-radius: 10rpx;
  display: flex;
  justify-content: center;
  align-items: center;
  position: relative;
}

.comfort-canvas {
  width: 200rpx;
  height: 200rpx;
}

.score-text {
  position: absolute;
  font-size: 40rpx;
  font-weight: 600;
  color: #10c686;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
}

/* 卡片底部 */
.user-card-footer {
  padding: 0 20rpx 20rpx;
}

.history-btn {
  width: 70%;
  height: 80rpx;
  background-color: #0E9D60;
  color: white;
  font-size: 28rpx;
  border: none;
  border-radius: 10rpx;
  display: flex;
  justify-content: center;
  align-items: center;
}

.history-btn:active {
  background-color: #0da870;
}
</style>