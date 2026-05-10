<template>
  <view class="container">
    <view class="header">
      <text class="title">传感器数据监控</text>
      <view class="status" :class="{ connected: isConnected, disconnected: !isConnected }">
        <text>{{ isConnected ? '已连接' : '未连接' }}</text>
      </view>
    </view>

    <view class="data-display">
      <view class="data-item" v-if="sensorData">
        <text class="label">心率 (Heart Rate):</text>
        <text class="value">{{ sensorData.heartRate }} bpm</text>
      </view>

      <view class="data-item" v-if="sensorData">
        <text class="label">肌电数据 (EMG):</text>
        <view class="emg-values">
          <text v-for="(value, index) in sensorData.emg" :key="index" class="emg-value">
            {{ value }}
          </text>
        </view>
      </view>

      <view class="data-item" v-if="sensorData">
        <text class="label">时间戳:</text>
        <text class="value">{{ formatTime(sensorData.timestamp) }}</text>
      </view>
    </view>

    <view class="log-area">
      <text class="log-title">连接日志:</text>
      <scroll-view class="log-content" scroll-y>
        <text v-for="(log, index) in logs" :key="index" class="log-item">
          {{ log }}
        </text>
      </scroll-view>
    </view>
  </view>
</template>

<script>
export default {
  data() {
    return {
      socketTask: null,
      isConnected: false,
      sensorData: null,
      logs: [],
      reconnectTimer: null,
      reconnectAttempts: 0,
      maxReconnectAttempts: 5,
      reconnectInterval: 3000 // 3秒
    }
  },
  onLoad() {
    this.connectWebSocket()
  },
  onUnload() {
    this.closeWebSocket()
  },
  methods: {
    /**
     * 连接 WebSocket
     */
    connectWebSocket() {
      const wsUrl = 'ws://127.0.0.1:8282'
      
      this.addLog(`正在连接 WebSocket: ${wsUrl}`)
      
      // uni-app 中使用 uni.connectSocket 创建 WebSocket 连接
      this.socketTask = uni.connectSocket({
        url: wsUrl,
        success: () => {
          this.addLog('WebSocket 连接请求已发送')
        },
        fail: (err) => {
          this.addLog(`连接失败: ${JSON.stringify(err)}`)
          this.scheduleReconnect()
        }
      })

      // 监听连接打开
      this.socketTask.onOpen(() => {
        this.isConnected = true
        this.reconnectAttempts = 0
        this.addLog('WebSocket 连接已建立')
        console.log('WebSocket connected')
      })

      // 监听消息
      this.socketTask.onMessage((res) => {
        try {
          const data = JSON.parse(res.data)
          console.log('Received WebSocket message:', data)
          
          // 打印到控制台
          console.log('Sensor Data:', {
            heartRate: data.heartRate,
            emg: data.emg,
            timestamp: data.timestamp
          })

          // 更新数据
          if (data.type === 'sensor_data') {
            this.sensorData = data
            this.addLog(`收到数据: 心率=${data.heartRate}, EMG长度=${data.emg.length}`)
          } else if (data.type === 'welcome') {
            this.addLog(`服务器欢迎消息: ${data.message}`)
          }
        } catch (e) {
          this.addLog(`解析消息失败: ${e.message}`)
          console.error('Parse message error:', e)
        }
      })

      // 监听错误
      this.socketTask.onError((err) => {
        this.addLog(`WebSocket 错误: ${JSON.stringify(err)}`)
        console.error('WebSocket error:', err)
        this.isConnected = false
        this.scheduleReconnect()
      })

      // 监听连接关闭
      this.socketTask.onClose((res) => {
        this.isConnected = false
        this.addLog(`WebSocket 连接已关闭: ${JSON.stringify(res)}`)
        console.log('WebSocket closed:', res)
        
        // 如果不是主动关闭，则尝试重连
        if (res.code !== 1000) {
          this.scheduleReconnect()
        }
      })
    },

    /**
     * 关闭 WebSocket 连接
     */
    closeWebSocket() {
      if (this.reconnectTimer) {
        clearTimeout(this.reconnectTimer)
        this.reconnectTimer = null
      }
      
      if (this.socketTask) {
        this.socketTask.close({
          code: 1000,
          reason: '页面关闭'
        })
        this.socketTask = null
      }
      this.isConnected = false
    },

    /**
     * 安排重连
     */
    scheduleReconnect() {
      if (this.reconnectAttempts >= this.maxReconnectAttempts) {
        this.addLog('已达到最大重连次数，停止重连')
        return
      }

      if (this.reconnectTimer) {
        return // 已有重连任务在等待
      }

      this.reconnectAttempts++
      const delay = this.reconnectInterval * this.reconnectAttempts
      
      this.addLog(`${delay / 1000}秒后尝试第 ${this.reconnectAttempts} 次重连...`)
      
      this.reconnectTimer = setTimeout(() => {
        this.reconnectTimer = null
        this.addLog(`开始第 ${this.reconnectAttempts} 次重连`)
        this.connectWebSocket()
      }, delay)
    },

    /**
     * 添加日志
     */
    addLog(message) {
      const timestamp = new Date().toLocaleTimeString()
      this.logs.unshift(`[${timestamp}] ${message}`)
      
      // 限制日志数量，避免内存溢出
      if (this.logs.length > 50) {
        this.logs.pop()
      }
    },

    /**
     * 格式化时间戳
     */
    formatTime(timestamp) {
      if (!timestamp) return ''
      const date = new Date(timestamp * 1000)
      return date.toLocaleString('zh-CN')
    }
  }
}
</script>

<style scoped>
.container {
  padding: 20rpx;
  min-height: 100vh;
  background-color: #f5f5f5;
}

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20rpx;
  background-color: #fff;
  border-radius: 10rpx;
  margin-bottom: 20rpx;
}

.title {
  font-size: 36rpx;
  font-weight: bold;
  color: #333;
}

.status {
  padding: 10rpx 20rpx;
  border-radius: 20rpx;
  font-size: 24rpx;
}

.status.connected {
  background-color: #4caf50;
  color: #fff;
}

.status.disconnected {
  background-color: #f44336;
  color: #fff;
}

.data-display {
  background-color: #fff;
  border-radius: 10rpx;
  padding: 30rpx;
  margin-bottom: 20rpx;
}

.data-item {
  margin-bottom: 30rpx;
}

.data-item:last-child {
  margin-bottom: 0;
}

.label {
  font-size: 28rpx;
  color: #666;
  display: block;
  margin-bottom: 10rpx;
}

.value {
  font-size: 32rpx;
  color: #333;
  font-weight: bold;
}

.emg-values {
  display: flex;
  flex-wrap: wrap;
  gap: 10rpx;
}

.emg-value {
  font-size: 24rpx;
  color: #333;
  background-color: #e3f2fd;
  padding: 5rpx 10rpx;
  border-radius: 5rpx;
}

.log-area {
  background-color: #fff;
  border-radius: 10rpx;
  padding: 20rpx;
  height: 400rpx;
}

.log-title {
  font-size: 28rpx;
  font-weight: bold;
  color: #333;
  margin-bottom: 10rpx;
  display: block;
}

.log-content {
  height: 350rpx;
  background-color: #f9f9f9;
  border-radius: 5rpx;
  padding: 10rpx;
}

.log-item {
  font-size: 24rpx;
  color: #666;
  display: block;
  margin-bottom: 5rpx;
  line-height: 1.5;
}
</style>

