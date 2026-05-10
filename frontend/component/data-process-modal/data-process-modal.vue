<template>
  <view class="modal-overlay" v-if="visible" @tap="handleOverlayClick">
    <view class="modal-content" @tap.stop>
      <!-- 顶部标题栏 -->
      <view class="modal-header">
        <text class="modal-title">数据处理</text>
        <view class="close-btn" @tap="handleClose">
          <text>×</text>
        </view>
      </view>
      
      <!-- 数据处理选项 -->
      <view class="process-options">
        <view 
          v-for="(option, index) in processOptions" 
          :key="index"
          class="process-option"
          :class="{ 
            'selected': selectedOptions.includes(option.id),
            'hover': hoveredOption === option.id
          }"
          @tap="toggleOption(option.id)"
          @touchstart="hoveredOption = option.id"
          @touchend="hoveredOption = null"
          @touchcancel="hoveredOption = null"
        >
          <view class="option-icon">
            <text class="icon-text">{{ option.icon }}</text>
          </view>
          <text class="option-label">{{ option.label }}</text>
        </view>
      </view>
      
      <!-- 底部按钮 -->
      <view class="modal-footer">
        <button class="cancel-btn" @tap="handleClose">取消</button>
        <button class="confirm-btn" @tap="handleConfirm">确认</button>
      </view>
    </view>
  </view>
</template>

<script>
export default {
  name: 'DataProcessModal',
  props: {
    visible: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      selectedOptions: [],
      hoveredOption: null,
      processOptions: [
        {
          id: 'filter',
          label: '数据滤波',
          icon: '📊'
        },
        {
          id: 'rectify',
          label: '整流',
          icon: '📈'
        },
        {
          id: 'smooth',
          label: '平滑过滤',
          icon: '📉'
        },
        {
          id: 'normalize',
          label: '幅度归一化',
          icon: '📊'
        },
        {
          id: 'integrate',
          label: '积分',
          icon: '📊'
        }
      ]
    }
  },
  methods: {
    toggleOption(optionId) {
      const index = this.selectedOptions.indexOf(optionId)
      if (index > -1) {
        // 取消选择
        this.selectedOptions.splice(index, 1)
      } else {
        // 选择
        this.selectedOptions.push(optionId)
      }
    },
    handleClose() {
      this.$emit('close')
    },
    handleOverlayClick() {
      this.handleClose()
    },
    handleConfirm() {
      if (this.selectedOptions.length === 0) {
        uni.showToast({
          title: '请至少选择一种处理方式',
          icon: 'none',
          duration: 2000
        })
        return
      }
      
      this.$emit('confirm', this.selectedOptions)
      this.handleClose()
    }
  },
  watch: {
    visible(newVal) {
      if (!newVal) {
        // 关闭时重置选择
        this.selectedOptions = []
        this.hoveredOption = null
      }
    }
  }
}
</script>

<style scoped>
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.6);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
}

.modal-content {
  background-color: rgba(18, 67, 53, 1);
  border-radius: 20rpx;
  width: 90%;
  max-width: 800rpx;
  padding: 40rpx;
  box-shadow: 0 8rpx 32rpx rgba(0, 0, 0, 0.3);
  border: 1rpx solid rgba(255, 255, 255, 0.1);
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 40rpx;
  padding-bottom: 20rpx;
  border-bottom: 1rpx solid rgba(255, 255, 255, 0.1);
}

.modal-title {
  font-size: 36rpx;
  font-weight: bold;
  color: rgba(255, 255, 255, 0.95);
}

.close-btn {
  width: 60rpx;
  height: 60rpx;
  display: flex;
  justify-content: center;
  align-items: center;
  border-radius: 50%;
  background-color: rgba(255, 255, 255, 0.1);
  color: rgba(255, 255, 255, 0.8);
  font-size: 40rpx;
  cursor: pointer;
  transition: all 0.3s;
}

.close-btn:active {
  background-color: rgba(255, 255, 255, 0.2);
  transform: scale(0.95);
}

.process-options {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 20rpx;
  margin-bottom: 40rpx;
}

.process-option {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 30rpx 20rpx;
  border-radius: 12rpx;
  background-color: rgba(255, 255, 255, 0.05);
  border: 2rpx solid rgba(255, 255, 255, 0.1);
  cursor: pointer;
  transition: all 0.3s;
  min-height: 150rpx;
}

.process-option.hover {
  background-color: rgba(14, 157, 96, 0.2);
  border-color: rgba(14, 157, 96, 0.5);
  transform: translateY(-4rpx);
  box-shadow: 0 4rpx 12rpx rgba(14, 157, 96, 0.3);
}

/* 移动端触摸反馈 */
.process-option:active {
  transform: scale(0.95);
  background-color: rgba(14, 157, 96, 0.3);
}

.process-option.selected {
  background-color: rgba(14, 157, 96, 0.3);
  border-color: #0e9d60;
  box-shadow: 0 4rpx 16rpx rgba(14, 157, 96, 0.4);
}

.process-option.selected.hover {
  background-color: rgba(14, 157, 96, 0.4);
  transform: translateY(-4rpx);
}

.option-icon {
  width: 80rpx;
  height: 80rpx;
  display: flex;
  justify-content: center;
  align-items: center;
  margin-bottom: 15rpx;
  font-size: 48rpx;
}

.option-label {
  font-size: 24rpx;
  color: rgba(255, 255, 255, 0.9);
  text-align: center;
  line-height: 1.4;
}

.process-option.selected .option-label {
  color: #0e9d60;
  font-weight: 600;
}

.modal-footer {
  display: flex;
  justify-content: flex-end;
  gap: 20rpx;
  padding-top: 20rpx;
  border-top: 1rpx solid rgba(255, 255, 255, 0.1);
}

.cancel-btn,
.confirm-btn {
  padding: 16rpx 40rpx;
  border-radius: 8rpx;
  font-size: 28rpx;
  border: none;
  cursor: pointer;
  transition: all 0.3s;
  min-width: 120rpx;
  height: 70rpx;
  display: flex;
  align-items: center;
  justify-content: center;
}

.cancel-btn {
  background-color: rgba(255, 255, 255, 0.1);
  color: rgba(255, 255, 255, 0.8);
}

.cancel-btn:active {
  background-color: rgba(255, 255, 255, 0.2);
  transform: scale(0.95);
}

.confirm-btn {
  background-color: #0e9d60;
  color: white;
}

.confirm-btn:active {
  background-color: #0a643e;
  transform: scale(0.95);
}

/* 响应式设计 */
@media (max-width: 768px) {
  .process-options {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .modal-content {
    width: 95%;
    padding: 30rpx;
  }
}
</style>

