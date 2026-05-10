<template>
  <view class="date-range-picker">
    <view class="picker-display" @click="showPicker = true">
      <text class="picker-text">{{ displayText }}</text>
      <text class="picker-arrow">▼</text>
    </view>
    
    <!-- 日期选择弹窗 -->
    <view class="picker-modal" v-if="showPicker" @click="closeModal">
      <view class="picker-content" @click.stop>
        <view class="picker-header">
          <text class="picker-title">选择日期范围</text>
          <text class="picker-close" @click="closeModal">×</text>
        </view>
        
        <view class="picker-body">
          <view class="date-section">
            <text class="date-label">开始日期</text>
            <picker 
              mode="date" 
              :value="startDate" 
              @change="onStartDateChange"
              :start="minDate"
              :end="maxDate"
            >
              <view class="date-input">{{ startDate }}</view>
            </picker>
          </view>
          
          <view class="date-section">
            <text class="date-label">结束日期</text>
            <picker 
              mode="date" 
              :value="endDate" 
              @change="onEndDateChange"
              :start="startDate"
              :end="maxDate"
            >
              <view class="date-input">{{ endDate }}</view>
            </picker>
          </view>
        </view>
        
        <view class="picker-footer">
          <button class="picker-btn cancel" @click="closeModal">取消</button>
          <button class="picker-btn confirm" @click="confirmSelection">确认</button>
        </view>
      </view>
    </view>
  </view>
</template>

<script>
export default {
  name: 'DateRangePicker',
  props: {
    value: {
      type: Object,
      default: () => ({
        start: '',
        end: ''
      })
    }
  },
  data() {
    return {
      showPicker: false,
      startDate: '',
      endDate: '',
      minDate: '2020-01-01',
      maxDate: '2030-12-31'
    }
  },
  computed: {
    displayText() {
      if (this.startDate && this.endDate) {
        // 格式化日期显示
        const start = this.formatDate(this.startDate)
        const end = this.formatDate(this.endDate)
        return `${start} - ${end}`
      }
      return '请选择日期范围'
    }
  },
  watch: {
    value: {
      immediate: true,
      handler(newVal) {
        if (newVal && newVal.start && newVal.end) {
          this.startDate = newVal.start
          this.endDate = newVal.end
        } else {
          // 默认值：当前日期范围
          const today = new Date()
          const endDate = new Date(today)
          const startDate = new Date(today)
          startDate.setMonth(startDate.getMonth() - 1) // 默认一个月前到今天
          
          this.startDate = this.formatDateForPicker(startDate)
          this.endDate = this.formatDateForPicker(endDate)
        }
      }
    }
  },
  methods: {
    formatDateForPicker(date) {
      const year = date.getFullYear()
      const month = String(date.getMonth() + 1).padStart(2, '0')
      const day = String(date.getDate()).padStart(2, '0')
      return `${year}-${month}-${day}`
    },
    formatDate(dateStr) {
      if (!dateStr) return ''
      const date = new Date(dateStr)
      const year = date.getFullYear()
      const month = date.getMonth() + 1
      const day = date.getDate()
      return `${year}年${month}月${day}日`
    },
    onStartDateChange(e) {
      this.startDate = e.detail.value
      // 如果开始日期大于结束日期，自动调整结束日期
      if (this.endDate && this.startDate > this.endDate) {
        this.endDate = this.startDate
      }
    },
    onEndDateChange(e) {
      this.endDate = e.detail.value
    },
    confirmSelection() {
      if (this.startDate && this.endDate) {
        this.$emit('input', {
          start: this.startDate,
          end: this.endDate
        })
        this.$emit('change', {
          start: this.startDate,
          end: this.endDate
        })
        this.showPicker = false
      } else {
        uni.showToast({
          title: '请选择完整的日期范围',
          icon: 'none'
        })
      }
    },
    closeModal() {
      this.showPicker = false
    }
  }
}
</script>

<style scoped>
.date-range-picker {
  position: relative;
}

.picker-display {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12rpx 20rpx;
  background-color: rgba(255, 255, 255, 0.1);
  border: 1rpx solid rgba(255, 255, 255, 0.2);
  border-radius: 8rpx;
  cursor: pointer;
  min-width: 300rpx;
}

.picker-text {
  color: rgba(255, 255, 255, 0.9);
  font-size: 26rpx;
}

.picker-arrow {
  color: rgba(255, 255, 255, 0.7);
  font-size: 20rpx;
  margin-left: 10rpx;
}

.picker-modal {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.5);
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: center;
}

.picker-content {
  background-color: rgba(18, 67, 53, 1);
  border-radius: 16rpx;
  width: 80%;
  max-width: 600rpx;
  padding: 40rpx;
  box-shadow: 0 8rpx 40rpx rgba(0, 0, 0, 0.3);
}

.picker-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 40rpx;
  padding-bottom: 20rpx;
  border-bottom: 1rpx solid rgba(255, 255, 255, 0.1);
}

.picker-title {
  font-size: 32rpx;
  font-weight: bold;
  color: rgba(255, 255, 255, 0.9);
}

.picker-close {
  font-size: 48rpx;
  color: rgba(255, 255, 255, 0.7);
  cursor: pointer;
  line-height: 1;
}

.picker-body {
  display: flex;
  flex-direction: column;
  gap: 30rpx;
  margin-bottom: 40rpx;
}

.date-section {
  display: flex;
  flex-direction: column;
  gap: 15rpx;
}

.date-label {
  font-size: 26rpx;
  color: rgba(255, 255, 255, 0.8);
}

.date-input {
  padding: 15rpx 20rpx;
  background-color: rgba(255, 255, 255, 0.1);
  border: 1rpx solid rgba(255, 255, 255, 0.2);
  border-radius: 8rpx;
  color: rgba(255, 255, 255, 0.9);
  font-size: 28rpx;
}

.picker-footer {
  display: flex;
  gap: 20rpx;
  justify-content: flex-end;
}

.picker-btn {
  padding: 15rpx 40rpx;
  border-radius: 8rpx;
  font-size: 28rpx;
  border: none;
  cursor: pointer;
}

.picker-btn.cancel {
  background-color: rgba(255, 255, 255, 0.1);
  color: rgba(255, 255, 255, 0.9);
}

.picker-btn.confirm {
  background-color: #0e9d60;
  color: white;
}

.picker-btn.confirm:active {
  background-color: #0a643e;
}
</style>



