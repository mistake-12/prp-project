<template>
  <layout>
    <view class="page-content">
      <!-- 顶部标题和按钮区域 -->
      <view class="container">
        <view class="long-bar-component">
          <view class="left-text">
            <text class="page-title">工作台主页</text>
          </view>
          <view class="right-buttons">
            <button class="btn btn-primary" @tap="handleDataProcess">数据处理</button>
            <button class="btn btn-secondary" @tap="handleNewSession">开启新会话</button>
          </view>
        </view>
      </view>
      
      <!-- 主要内容区域 -->
      <view class="content-card">
        <!-- 左侧区域 -->
        <view class="left-component">
          <view class="left-card">
            <!-- 左上三个卡片区域 -->
            <view class="left-up-component">
              <!-- 设备状态卡片 -->
              <view class="left-up-card1 info-card">
                <view class="card-title">设备状态</view>
                <view class="device-list">
                  <view 
                    v-for="(device, index) in deviceStatus" 
                    :key="index" 
                    class="device-item"
                  >
                    <view class="device-status">
                      <view 
                        class="status-dot" 
                        :class="device.connected ? 'connected' : 'disconnected'"
                      ></view>
                      <text class="device-name">{{ device.name }}</text>
                    </view>
                    <text class="device-state">{{ device.connected ? '已连接' : '已断开' }}</text>
                  </view>
                </view>
              </view>
              
              <!-- 当前实验卡片 -->
              <view class="left-up-card2 info-card">
                <view class="card-title">当前实验</view>
                <view class="experiment-info">
                  <view class="info-row">
                    <text class="info-label">按摩椅状态：</text>
                    <view class="status-badge">
                      <view class="status-dot connected"></view>
                      <text>正在使用</text>
                    </view>
                  </view>
                  <view class="info-row">
                    <text class="info-label">按摩程序：</text>
                    <text class="info-value">{{ currentExperiment.program }}</text>
                  </view>
                  <view class="info-row">
                    <text class="info-label">持续时间：</text>
                    <text class="info-value">{{ currentExperiment.duration }}</text>
                  </view>
                </view>
              </view>
              
              <!-- 最近一次实验记录卡片 -->
              <view class="left-up-card3 info-card">
                <view class="card-title">最近一次实验记录</view>
                <view class="experiment-info">
                  <view class="info-row">
                    <text class="info-label">日期：</text>
                    <text class="info-value">{{ lastExperiment.date }}</text>
                  </view>
                  <view class="info-row">
                    <text class="info-label">时长：</text>
                    <text class="info-value">{{ lastExperiment.duration }}</text>
                  </view>
                  <view class="info-row">
                    <text class="info-label">肌电均值：</text>
                    <text class="info-value">{{ lastExperiment.emgAverage }}</text>
                  </view>
                </view>
              </view>
            </view>
            
            <!-- 左下图表区域 - 双图表布局 -->
            <view class="left-down-component charts-container">
              <!-- 肌电数据图表 -->
              <view class="chart-card emg-chart">
                <view class="chart-title">肌电数据 (峰值: {{ dataMetrics.emgPeak }} μV)</view>
                <view class="chart-wrapper" v-if="isTestPrepared">
                  <line-chart 
                    :data="emgDataList"
                    color="#0e9d60"
                    :y-min="-100"
                    :y-max="100"
                    :show-area="true"
                  ></line-chart>
                </view>
                <view class="chart-placeholder" v-else>
                  <text>请先点击"准备测试"开始显示数据</text>
                </view>
              </view>
              
              <!-- 心率数据图表 -->
              <view class="chart-card heart-rate-chart">
                <view class="chart-title">心率数据 (当前: {{ currentHeartRate }} bpm)</view>
                <view class="chart-wrapper" v-if="isTestPrepared">
                  <line-chart 
                    :data="heartRateDataList"
                    color="#FF8C42"
                    :y-min="60"
                    :y-max="120"
                    :show-area="true"
                  ></line-chart>
                </view>
                <view class="chart-placeholder" v-else>
                  <text>请先点击"准备测试"开始显示数据</text>
                </view>
              </view>
            </view>
          </view>
        </view>
        
        <!-- 右侧区域 -->
        <view class="right-component">
          <view class="right-card">
            <!-- 数据指标卡片 -->
            <view class="right-card-item data-metrics-card">
              <view class="card-title">数据指标</view>
              <view class="metrics-grid">
                <view class="metric-item">
                  <text class="metric-label">平均心率</text>
                  <text class="metric-value">{{ dataMetrics.averageHeartRate }}</text>
                  <text class="metric-unit">bpm</text>
                </view>
                <view class="metric-item">
                  <text class="metric-label">心率变异性</text>
                  <text class="metric-value">{{ dataMetrics.heartRateVariability }}</text>
                  <text class="metric-unit">ms</text>
                </view>
                <view class="metric-item">
                  <text class="metric-label">肌电活动峰值</text>
                  <text class="metric-value">{{ dataMetrics.emgPeak }}</text>
                  <text class="metric-unit">μV</text>
                </view>
                <view class="metric-item">
                  <text class="metric-label">肌电活动均值</text>
                  <text class="metric-value">{{ dataMetrics.emgAverage }}</text>
                  <text class="metric-unit">μV</text>
                </view>
              </view>
            </view>
            
            <!-- 综合舒适指数卡片 -->
            <view class="right-card-item comfort-index-card">
              <view class="card-title">综合舒适指数</view>
              <view class="ring-chart-wrapper">
                <!-- 使用uCharts环形图 -->
                <ucharts-ring 
                  :value="comfortIndex.value" 
                  :label="comfortIndex.label"
                  :color="comfortIndexColor"
                ></ucharts-ring>
              </view>
            </view>
            
            <!-- 身体部位舒适度卡片 -->
            <view class="right-card-item body-parts-card">
              <view class="card-title">身体部位舒适度</view>
              <view class="body-parts-list">
                <view 
                  v-for="(part, index) in bodyParts" 
                  :key="index" 
                  class="body-part-item"
                >
                  <view class="part-info">
                    <text class="part-name">{{ part.name }}</text>
                    <text class="part-value">{{ part.value }}</text>
                  </view>
                  <view class="progress-bar">
                    <view 
                      class="progress-fill" 
                      :style="{ width: part.value + '%' }"
                    ></view>
                  </view>
                </view>
              </view>
            </view>
            
            <!-- 控制台卡片 -->
            <view class="right-card-item control-panel-card">
              <view class="card-title">控制台</view>
              <view class="control-list">
                <view 
                  v-for="(control, index) in controlPanel" 
                  :key="index" 
                  class="control-item"
                >
                  <text class="control-label">{{ control.label }}</text>
                  <button 
                    class="control-btn" 
                    :class="{
                      'btn-active': control.isActive,
                      'btn-stopped': control.isStopped
                    }"
                    @tap="handleControl(control.action, index)"
                  >
                    {{ control.buttonText }}
                  </button>
                </view>
              </view>
            </view>
          </view>
        </view>
      </view>
      
      <!-- 数据处理弹窗 -->
      <data-process-modal 
        :visible="showDataProcessModal"
        @close="showDataProcessModal = false"
        @confirm="handleDataProcessConfirm"
      ></data-process-modal>
    </view>
  </layout>
</template>

<script>
import layout from '@/component/layout/layout.vue'
import lineChart from '@/component/chart/line-chart.vue'
import uchartsRing from '@/component/chart/ucharts-ring.vue'
import dataProcessModal from '@/component/data-process-modal/data-process-modal.vue'

export default {
  name: "MainHomePage",
  components: {
    layout,
    lineChart,
    uchartsRing,
    dataProcessModal
  },
  data() {
    return {
      button1Text: "数据处理",
      button2Text: "开启新会话",
      // 设备状态数据
      deviceStatus: [
        { name: '按摩椅', connected: true },
        { name: '心率传感器', connected: true },
        { name: '肌电传感器', connected: false }
      ],
      // 当前实验数据
      currentExperiment: {
        program: '指压按摩',
        duration: '15:00'
      },
      // 最近一次实验记录
      lastExperiment: {
        date: '2025年10月1日',
        duration: '30分钟',
        emgAverage: '120 μV'
      },
      // WebSocket 连接
      socketTask: null,
      isWebSocketConnected: false,
      // 实时心率数据（直接覆盖更新）
      currentHeartRate: 75,
      // 心率数据列表（滑动窗口，用于折线图显示）
      heartRateDataList: new Array(100).fill(75),
      // 肌电数据列表（滑动窗口，固定长度100）
      emgDataList: new Array(100).fill(0),
      // 数据指标
      dataMetrics: {
        averageHeartRate: 85,
        heartRateVariability: 12.5,
        emgPeak: 150,
        emgAverage: 95
      },
      // 舒适指数颜色
      comfortIndexColor: '#0e9d60',
      // 综合舒适指数
      comfortIndex: {
        value: 82,
        label: '中度放松'
      },
      // 身体部位舒适度
      bodyParts: [
        { name: '肩部', value: 56 },
        { name: '背部', value: 85 },
        { name: '腿部', value: 70 },
        { name: '手臂', value: 70 }
      ],
      // 控制台状态
      controlPanel: [
        { 
          label: '1. 准备测试', 
          action: 'prepare', 
          buttonText: '开始',
          isActive: false,
          isStopped: false
        },
        { 
          label: '2. 开始数据采集', 
          action: 'collect', 
          buttonText: '开始',
          isActive: false,
          isStopped: false
        },
        { 
          label: '3. 保存数据', 
          action: 'save', 
          buttonText: '保存',
          isActive: false,
          isStopped: false
        }
      ],
      // 测试状态
      isTestPrepared: false,  // 是否已准备测试
      isCollecting: false,     // 是否正在采集数据
      collectedData: null,     // 采集的数据
      // 数据处理弹窗
      showDataProcessModal: false,
      selectedProcessOptions: []
    }
  },
  mounted() {
    // 启动定时器更新持续时间
    this.startTimer()
    // 连接 WebSocket
    this.connectWebSocket()
  },
  beforeDestroy() {
    // 关闭 WebSocket 连接
    this.closeWebSocket()
    if (this.timer) {
      clearInterval(this.timer)
    }
  },
  computed: {
    /**
     * 将心率值（60-120）转换为百分比（0-100）
     * 用于环形图显示
     */
    heartRatePercentage() {
      // 心率范围：60-120 bpm，映射到 0-100%
      const minHR = 60
      const maxHR = 120
      const range = maxHR - minHR
      const percentage = ((this.currentHeartRate - minHR) / range) * 100
      // 确保在 0-100 范围内
      return Math.max(0, Math.min(100, Math.round(percentage)))
    }
  },
  methods: {
    /**
     * 连接 WebSocket
     */
    connectWebSocket() {
      const wsUrl = 'ws://127.0.0.1:8282'
      
      console.log('正在连接 WebSocket:', wsUrl)
      
      // uni-app 中使用 uni.connectSocket 创建 WebSocket 连接
      this.socketTask = uni.connectSocket({
        url: wsUrl,
        success: () => {
          console.log('WebSocket 连接请求已发送')
        },
        fail: (err) => {
          console.error('WebSocket 连接失败:', err)
          uni.showToast({
            title: 'WebSocket 连接失败',
            icon: 'none',
            duration: 2000
          })
          // 3秒后尝试重连
          setTimeout(() => {
            this.connectWebSocket()
          }, 3000)
        }
      })

      // 监听连接打开
      this.socketTask.onOpen(() => {
        this.isWebSocketConnected = true
        console.log('WebSocket 连接已建立')
        uni.showToast({
          title: '数据连接成功',
          icon: 'success',
          duration: 1500
        })
        // 更新设备状态
        this.deviceStatus.forEach(device => {
          if (device.name === '心率传感器' || device.name === '肌电传感器') {
            device.connected = true
          }
        })
      })

      // 监听消息
      this.socketTask.onMessage((res) => {
        try {
          const data = JSON.parse(res.data)
          console.log('收到 WebSocket 消息:', data)
          
          // 处理传感器数据（只有在准备测试后才处理）
          if (data.type === 'sensor_data' && this.isTestPrepared) {
            // 更新心率数据（直接覆盖 + 滑动窗口）
            if (data.heartRate !== undefined) {
              this.currentHeartRate = data.heartRate
              // 更新心率数据列表（滑动窗口）
              this.updateHeartRateData(data.heartRate)
              // 更新数据指标中的平均心率（这里简化处理，实际可以计算平均值）
              this.dataMetrics.averageHeartRate = data.heartRate
            }
            
            // 处理肌电数据（滑动窗口）
            if (data.emg && Array.isArray(data.emg) && data.emg.length > 0) {
              this.updateEMGData(data.emg)
            }
            
            // 如果正在采集数据，保存原始数据
            if (this.isCollecting && this.collectedData) {
              // 限制原始数据数量，避免内存溢出
              if (this.collectedData.rawData.length > 1000) {
                this.collectedData.rawData.shift() // 移除最旧的数据
              }
              
              this.collectedData.rawData.push({
                timestamp: data.timestamp,
                heartRate: data.heartRate,
                emg: data.emg
              })
            }
          } else if (data.type === 'welcome') {
            console.log('服务器欢迎消息:', data.message)
          }
        } catch (e) {
          console.error('解析 WebSocket 消息失败:', e)
        }
      })

      // 监听错误
      this.socketTask.onError((err) => {
        console.error('WebSocket 错误:', err)
        this.isWebSocketConnected = false
        uni.showToast({
          title: 'WebSocket 连接错误',
          icon: 'none',
          duration: 2000
        })
        // 更新设备状态
        this.deviceStatus.forEach(device => {
          if (device.name === '心率传感器' || device.name === '肌电传感器') {
            device.connected = false
          }
        })
      })

      // 监听连接关闭
      this.socketTask.onClose((res) => {
        this.isWebSocketConnected = false
        console.log('WebSocket 连接已关闭:', res)
        // 更新设备状态
        this.deviceStatus.forEach(device => {
          if (device.name === '心率传感器' || device.name === '肌电传感器') {
            device.connected = false
          }
        })
        
        // 如果不是主动关闭，则尝试重连
        if (res.code !== 1000) {
          console.log('尝试重新连接 WebSocket...')
          setTimeout(() => {
            this.connectWebSocket()
          }, 3000)
        }
      })
    },

    /**
     * 关闭 WebSocket 连接
     */
    closeWebSocket() {
      if (this.socketTask) {
        this.socketTask.close({
          code: 1000,
          reason: '页面关闭'
        })
        this.socketTask = null
      }
      this.isWebSocketConnected = false
    },

    /**
     * 更新心率数据（滑动窗口逻辑）
     * @param {Number} newHeartRate - 新收到的心率值
     */
    updateHeartRateData(newHeartRate) {
      // 滑动窗口逻辑：每次收到一个新心率值，添加到末尾，移除头部一个值
      this.heartRateDataList.push(newHeartRate)
      
      // 保持数组长度为100
      if (this.heartRateDataList.length > 100) {
        this.heartRateDataList = this.heartRateDataList.slice(-100)
      }
      
      console.log(`心率数据已更新，当前值: ${newHeartRate} bpm, 数组长度: ${this.heartRateDataList.length}`)
    },

    /**
     * 更新肌电数据（滑动窗口逻辑）
     * @param {Array} newEMGData - 新收到的 EMG 数据数组（例如10个点）
     */
    updateEMGData(newEMGData) {
      if (!Array.isArray(newEMGData) || newEMGData.length === 0) {
        return
      }

      // 滑动窗口逻辑：
      // 1. 将新数据 push 到数组末尾
      // 2. 同时 shift 掉头部相同数量的旧数据
      // 3. 保持数组总长度不变（100）
      
      const newDataCount = newEMGData.length
      
      // 将新数据添加到末尾
      this.emgDataList.push(...newEMGData)
      
      // 移除头部相同数量的旧数据，保持数组长度为100
      if (this.emgDataList.length > 100) {
        this.emgDataList = this.emgDataList.slice(-100)
      }
      
      // 更新数据指标
      if (this.emgDataList.length > 0) {
        // 计算肌电峰值（取绝对值）
        const absValues = this.emgDataList.map(v => Math.abs(v))
        this.dataMetrics.emgPeak = Math.max(...absValues)
        // 计算肌电平均值（取绝对值）
        const sum = this.emgDataList.reduce((acc, val) => acc + Math.abs(val), 0)
        this.dataMetrics.emgAverage = Math.round(sum / this.emgDataList.length)
      }
      
      console.log(`EMG 数据已更新，当前数组长度: ${this.emgDataList.length}, 新增: ${newDataCount} 个点`)
    },

    // 生成肌电数据（EMG爆发式活动模式）
    // 模拟图片中的EMG信号特征：三个明显的爆发期，期间有平静期
    generateEMGData(dataPoints = 33) {
      const data = []
      
      // 定义三个活动爆发期的位置（更符合图片中的时间分布）
      const burst1 = { start: 0.5, end: 1.75, peak: 1.1 }    // 第一个爆发期：0.5-1.75秒
      const burst2 = { start: 2.75, end: 3.75, peak: 3.25 }  // 第二个爆发期：2.75-3.75秒
      const burst3 = { start: 4.5, end: 5.25, peak: 4.9 }   // 第三个爆发期：4.5-5.25秒
      
      // 将时间范围映射到0-100（用于生成更多数据点）
      // 为了支持更大的容器，我们生成足够多的数据点
      const maxTime = 100 // 最大时间范围（对应X轴0-100）
      const timeScale = maxTime / 7 // 图片显示0-7秒，我们映射到0-100
      
      for (let i = 0; i < dataPoints; i++) {
        const time = (i / (dataPoints - 1)) * maxTime // 0-maxTime的时间范围
        const actualTime = time / timeScale // 转换为实际时间（0-7秒范围）
        
        let value = 0
        
        // 检查是否在爆发期内
        const inBurst1 = actualTime >= burst1.start && actualTime <= burst1.end
        const inBurst2 = actualTime >= burst2.start && actualTime <= burst2.end
        const inBurst3 = actualTime >= burst3.start && actualTime <= burst3.end
        
        if (inBurst1 || inBurst2 || inBurst3) {
          // 在爆发期内：创建高频、高振幅信号
          let peakTime = 0
          let burstDuration = 0
          
          if (inBurst1) {
            peakTime = burst1.peak
            burstDuration = burst1.end - burst1.start
          } else if (inBurst2) {
            peakTime = burst2.peak
            burstDuration = burst2.end - burst2.start
          } else {
            peakTime = burst3.peak
            burstDuration = burst3.end - burst3.start
          }
          
          // 计算到峰值的距离
          const distanceFromPeak = Math.abs(actualTime - peakTime)
          const maxDistance = burstDuration / 2
          
          // 峰值强度（根据图片，峰值可达150-180 μV）
          const peakIntensity = 140 + Math.random() * 40 // 140-180 μV
          
          // 根据距离峰值的远近计算基础强度
          const baseIntensity = peakIntensity * Math.max(0, 1 - distanceFromPeak / maxDistance)
          
          // 添加高频波动（模拟EMG信号的高频特性）
          const highFreq = Math.sin(i * 8) * 25 + Math.cos(i * 5) * 15
          const randomNoise = (Math.random() - 0.5) * 30
          
          value = baseIntensity + highFreq + randomNoise
          value = Math.max(50, value) // 爆发期最小值
        } else {
          // 平静期：接近基线，有少量噪声
          // 根据图片，平静期信号在20-40 μV左右
          value = 25 + Math.random() * 15 + (Math.random() - 0.5) * 10
          value = Math.max(15, Math.min(45, value))
        }
        
        // 确保值在合理范围内（0-200 μV）
        value = Math.max(10, Math.min(200, value))
        data.push(Math.round(value))
      }
      
      return data
    },
    
    // 生成心率数据（平滑变化，符合生理特征）
    generateHeartRateData(dataPoints = 33) {
      const data = []
      let currentHR = 72 // 初始心率
      
      for (let i = 0; i < dataPoints; i++) {
        const progress = i / (dataPoints - 1)
        
        // 模拟心率在按摩过程中的平滑变化
        // 开始较低，逐渐上升，达到峰值后缓慢下降
        let targetHR = 72
        
        if (progress < 0.4) {
          // 前40%：逐渐上升（适应期）
          targetHR = 72 + (progress / 0.4) * 18 // 72 -> 90 bpm
        } else if (progress < 0.7) {
          // 40%-70%：达到峰值并保持（活跃期）
          targetHR = 90 + (progress - 0.4) / 0.3 * 8 // 90 -> 98 bpm
        } else {
          // 后30%：缓慢下降（恢复期）
          targetHR = 98 - ((progress - 0.7) / 0.3) * 20 // 98 -> 78 bpm
        }
        
        // 平滑过渡（模拟生理反应的延迟）
        currentHR = currentHR * 0.75 + targetHR * 0.25
        
        // 添加正常的心率变异性（±2-3 bpm）
        const hrv = (Math.random() - 0.5) * 5
        // 添加轻微的呼吸性心律不齐（模拟）
        const respiratory = Math.sin(i * 0.5) * 2
        
        let value = currentHR + hrv + respiratory
        
        // 确保值在正常心率范围内（60-120 bpm）
        value = Math.max(62, Math.min(105, value))
        data.push(Math.round(value))
      }
      
      return data
    },
    
    // 启动定时器
    startTimer() {
      // 这里可以添加定时更新持续时间的逻辑
      // this.timer = setInterval(() => {
      //   // 更新持续时间
      // }, 1000)
    },
    // 处理数据处理按钮
    handleDataProcess() {
      // 检查是否有采集的数据
      if (!this.collectedData) {
        uni.showToast({
          title: '请先完成数据采集',
          icon: 'none',
          duration: 2000
        })
        return
      }
      
      // 显示数据处理弹窗
      this.showDataProcessModal = true
    },
    
    // 处理数据处理确认
    handleDataProcessConfirm(selectedOptions) {
      this.selectedProcessOptions = selectedOptions
      
      uni.showToast({
        title: '数据处理中...',
        icon: 'loading',
        duration: 1500
      })
      
      // 跳转到分析页面，传递处理选项和采集的数据
      setTimeout(() => {
        uni.navigateTo({
          url: `/pages/analysepage/analysepage?processOptions=${JSON.stringify(selectedOptions)}&hasData=true`,
          success: () => {
            console.log('跳转到分析页面成功')
          },
          fail: (err) => {
            console.error('跳转失败:', err)
            uni.showToast({
              title: '跳转失败，请重试',
              icon: 'none'
            })
          }
        })
      }, 1500)
    },
    // 处理开启新会话按钮
    handleNewSession() {
      uni.showModal({
        title: '开启新会话',
        content: '确定要开启新的实验会话吗？',
        success: (res) => {
          if (res.confirm) {
            uni.showToast({
              title: '新会话已开启',
              icon: 'success'
            })
            // 这里添加开启新会话的逻辑
            this.resetExperiment()
          }
        }
      })
    },
    // 重置实验数据
    resetExperiment() {
      this.currentExperiment.duration = '00:00'
      
      // 重置控制台状态
      this.controlPanel.forEach(control => {
        control.isActive = false
        control.isStopped = false
        if (control.action === 'prepare') {
          control.buttonText = '开始'
        } else if (control.action === 'collect') {
          control.buttonText = '开始'
        }
      })
      
      // 重置测试状态
      this.isTestPrepared = false
      this.isCollecting = false
      this.collectedData = null
      
      // 重置数据
      this.emgDataList = new Array(100).fill(0)
      this.heartRateDataList = new Array(100).fill(75)
      this.currentHeartRate = 75
      
      uni.showToast({
        title: '实验已重置',
        icon: 'success'
      })
    },
    // 处理控制台操作
    handleControl(action, index) {
      switch(action) {
        case 'prepare':
          if (!this.controlPanel[index].isActive) {
            // 开始准备测试
            this.controlPanel[index].isActive = true
            this.controlPanel[index].buttonText = '停止'
            this.isTestPrepared = true
            
            uni.showToast({
              title: '准备测试中...',
              icon: 'loading',
              duration: 1500
            })
            
            setTimeout(() => {
              uni.showToast({
                title: '测试准备完成，开始显示数据',
                icon: 'success',
                duration: 2000
              })
            }, 1500)
          } else {
            // 停止准备测试
            this.controlPanel[index].isActive = false
            this.controlPanel[index].buttonText = '开始'
            this.isTestPrepared = false
            
            // 重置数据
            this.emgDataList = new Array(100).fill(0)
            this.heartRateDataList = new Array(100).fill(75)
            
            uni.showToast({
              title: '测试已停止',
              icon: 'success'
            })
          }
          break
          
        case 'collect':
          if (!this.isTestPrepared) {
            uni.showToast({
              title: '请先准备测试',
              icon: 'none',
              duration: 2000
            })
            return
          }
          
          if (!this.controlPanel[index].isActive) {
            // 开始数据采集
            this.controlPanel[index].isActive = true
            this.controlPanel[index].buttonText = '停止'
            this.isCollecting = true
            
            // 初始化采集数据
            this.collectedData = {
              startTime: new Date().toISOString(),
              emgData: [],
              heartRateData: [],
              rawData: []
            }
            
            uni.showToast({
              title: '开始数据采集',
              icon: 'success'
            })
          } else {
            // 停止数据采集
            this.controlPanel[index].isActive = false
            this.controlPanel[index].buttonText = '开始'
            this.isCollecting = false
            
            // 保存采集的数据
            if (this.collectedData) {
              this.collectedData.endTime = new Date().toISOString()
              this.collectedData.duration = this.calculateDuration(
                this.collectedData.startTime,
                this.collectedData.endTime
              )
              
              // 保存采集的最终数据
              this.collectedData.emgData = [...this.emgDataList]
              this.collectedData.heartRateData = [...this.heartRateDataList]
              this.collectedData.metrics = {
                averageHeartRate: this.dataMetrics.averageHeartRate,
                emgPeak: this.dataMetrics.emgPeak,
                emgAverage: this.dataMetrics.emgAverage
              }
            }
            
            uni.showToast({
              title: '数据采集完成',
              icon: 'success',
              duration: 2000
            })
          }
          break
          
        case 'save':
          if (!this.collectedData) {
            uni.showToast({
              title: '请先完成数据采集',
              icon: 'none',
              duration: 2000
            })
            return
          }
          
          uni.showModal({
            title: '保存数据',
            content: '确定要保存当前采集的数据吗？',
            success: (res) => {
              if (res.confirm) {
                // 保存数据到本地存储或发送到服务器
                this.saveCollectedData()
                
                uni.showToast({
                  title: '数据保存成功',
                  icon: 'success'
                })
                
                // 保存后可以启用数据处理按钮
                this.controlPanel[2].isStopped = true
              }
            }
          })
          break
      }
    },
    
    // 保存采集的数据
    saveCollectedData() {
      // 保存到本地存储
      const savedData = {
        ...this.collectedData,
        savedAt: new Date().toISOString(),
        id: 'data_' + Date.now()
      }
      
      // 获取已保存的数据列表
      let savedDataList = uni.getStorageSync('collectedDataList') || []
      savedDataList.push(savedData)
      
      // 保存到本地
      uni.setStorageSync('collectedDataList', savedDataList)
      
      console.log('数据已保存:', savedData)
      
      // TODO: 可以在这里调用 API 保存到服务器
    },
    
    // 计算时长
    calculateDuration(startTime, endTime) {
      const start = new Date(startTime)
      const end = new Date(endTime)
      const diff = Math.floor((end - start) / 1000) // 秒
      const minutes = Math.floor(diff / 60)
      const seconds = diff % 60
      return `${minutes}分${seconds}秒`
    },
  }
}
</script>

<style scoped>
.page-content {
  padding: 50rpx;
  min-height: calc(100vh - 110rpx);
}

.container {
  padding: 0rpx;
  margin-bottom: 30rpx;
}

.long-bar-component {
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 100%;
  padding: 0 20rpx;
  box-sizing: border-box;
}

.left-text {
  flex: 1;
}

.page-title {
  font-size: 48rpx;
  font-weight: bold;
  color: white;
}

.right-buttons {
  display: flex;
  gap: 30rpx;
}

.btn {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 60rpx;
  padding: 0 40rpx;
  border-radius: 10rpx;
  font-size: 28rpx;
  border: none;
  transition: all 0.3s;
  background-color: #0e9d60;
  color: white;
}

.btn:active {
  background-color: #0a643e;
  transform: scale(0.95);
}

.content-card {
  display: flex;
  width: 100%;
  gap: 50rpx;
  min-height: calc(100vh - 200rpx);
  flex: 1;
  overflow: hidden;
  align-items: stretch;
}

/* 左侧区域 */
.left-component {
  flex: 1;
  min-width: 0;
  display: flex;
  flex-direction: column;
  height: 100%;
  min-height: 0;
}

.left-card {
  display: flex;
  flex-direction: column;
  width: 100%;
  gap: 30rpx;
  flex: 1;
  min-height: 0;
  height: 100%;
}

/* 左上三个卡片 */
.left-up-component {
  display: flex;
  width: 100%;
  gap: 20rpx;
  height: auto;
}

.left-up-card1,
.left-up-card2,
.left-up-card3 {
  flex: 1;
  min-width: 0;
  border-radius: 12rpx;
  background-color: rgba(18, 67, 53, 1);
  padding: 24rpx;
  box-shadow: 0 2rpx 12rpx rgba(0, 0, 0, 0.2);
  border: 1rpx solid rgba(255, 255, 255, 0.1);
}

/* 信息卡片通用样式 */
.info-card {
  display: flex;
  flex-direction: column;
}

.card-title {
  font-size: 30rpx;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.9);
  margin-bottom: 24rpx;
  text-align: left;
  letter-spacing: 0.5rpx;
}

/* 设备状态卡片 */
.device-list {
  display: flex;
  flex-direction: column;
  gap: 20rpx;
}

.device-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15rpx 0;
}

.device-status {
  display: flex;
  align-items: center;
  gap: 15rpx;
}

.status-dot {
  width: 16rpx;
  height: 16rpx;
  border-radius: 50%;
}

.status-dot.connected {
  background-color: #0e9d60;
}

.status-dot.disconnected {
  background-color: #ff8c42;
}

.device-name {
  font-size: 28rpx;
  color: rgba(255, 255, 255, 0.9);
}

.device-state {
  font-size: 26rpx;
  color: rgba(255, 255, 255, 0.7);
}

/* 实验信息卡片 */
.experiment-info {
  display: flex;
  flex-direction: column;
  gap: 20rpx;
}

.info-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10rpx 0;
}

.info-label {
  font-size: 26rpx;
  color: rgba(255, 255, 255, 0.7);
}

.info-value {
  font-size: 28rpx;
  color: rgba(255, 255, 255, 0.9);
  font-weight: 500;
}

.status-badge {
  display: flex;
  align-items: center;
  gap: 10rpx;
  font-size: 26rpx;
  color: #0e9d60;
}

/* 图表容器 */
.charts-container {
  display: flex;
  flex-direction: column;
  gap: 20rpx;
  flex: 1;
  min-height: 0;
}

/* 图表卡片 */
.chart-card {
  border-radius: 12rpx;
  background-color: rgba(18, 67, 53, 1);
  padding: 24rpx;
  box-shadow: 0 2rpx 12rpx rgba(0, 0, 0, 0.2);
  display: flex;
  flex-direction: column;
  flex: 1;
  min-height: 0;
  border: 1rpx solid rgba(255, 255, 255, 0.1);
}

.emg-chart {
  flex: 1;
}

.heart-rate-chart {
  flex: 1;
}

.chart-title {
  font-size: 30rpx;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.9);
  margin-bottom: 20rpx;
  text-align: left;
  letter-spacing: 0.5rpx;
}

.chart-wrapper {
  width: 100%;
  flex: 1;
  min-height: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
  border-radius: 8rpx;
}

/* 右侧区域 */
.right-component {
  width: 550rpx;
  flex-shrink: 0;
  display: flex;
  flex-direction: column;
  height: 100%;
  min-height: 0;
}

.right-card {
  display: flex;
  flex-direction: column;
  width: 100%;
  gap: 30rpx;
  height: 100%;
  min-height: 0;
}

.right-card-item {
  border-radius: 12rpx;
  background-color: rgba(18, 67, 53, 1);
  padding: 24rpx;
  box-shadow: 0 2rpx 12rpx rgba(0, 0, 0, 0.2);
  display: flex;
  flex-direction: column;
  border: 1rpx solid rgba(255, 255, 255, 0.1);
}

/* 数据指标卡片 */
.data-metrics-card {
  flex: 0 0 auto;
}

.metrics-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20rpx;
  margin-top: 10rpx;
}

.metric-item {
  display: flex;
  flex-direction: column;
  gap: 8rpx;
  padding: 15rpx;
  background-color: rgba(255, 255, 255, 0.05);
  border-radius: 8rpx;
  border: 1rpx solid rgba(255, 255, 255, 0.1);
}

.metric-label {
  font-size: 24rpx;
  color: rgba(255, 255, 255, 0.7);
  line-height: 1.4;
}

.metric-value {
  font-size: 36rpx;
  font-weight: bold;
  color: rgba(255, 255, 255, 0.95);
  line-height: 1.2;
}

.metric-unit {
  font-size: 22rpx;
  color: rgba(255, 255, 255, 0.6);
  margin-top: 4rpx;
}

/* 综合舒适指数卡片 */
.comfort-index-card {
  flex: 0 0 auto;
  align-items: center;
  justify-content: flex-start;
  padding-top: 20rpx;
}

.ring-chart-wrapper {
  width: 100%;
  min-height: 300rpx;
  height: 300rpx;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 20rpx 0;
  position: relative;
}

/* 身体部位舒适度卡片 */
.body-parts-card {
  flex: 0 0 auto;
}

.body-parts-list {
  display: flex;
  flex-direction: column;
  gap: 25rpx;
  margin-top: 20rpx;
}

.body-part-item {
  display: flex;
  flex-direction: column;
  gap: 10rpx;
}

.part-info {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.part-name {
  font-size: 28rpx;
  color: rgba(255, 255, 255, 0.9);
}

.part-value {
  font-size: 28rpx;
  color: #0e9d60;
  font-weight: bold;
}

.progress-bar {
  width: 100%;
  height: 12rpx;
  background-color: #e0e0e0;
  border-radius: 6rpx;
  overflow: hidden;
}

.progress-fill {
  height: 100%;
  background-color: #0e9d60;
  border-radius: 6rpx;
  transition: width 0.3s ease;
}

/* 控制台卡片 */
.control-panel-card {
  flex: 1 1 auto;
  display: flex;
  flex-direction: column;
  min-height: 0;
  justify-content: flex-start;
}

.control-list {
  display: flex;
  flex-direction: column;
  gap: 0;
  margin-top: 20rpx;
  flex: 1;
  justify-content: flex-start;
  min-height: 0;
}

.control-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0;
  min-height: 60rpx;
  height: 60rpx;
  margin-bottom: 20rpx;
  box-sizing: border-box;
}

.control-item:last-child {
  margin-bottom: 0;
}

.control-label {
  font-size: 28rpx;
  color: rgba(255, 255, 255, 0.9);
  line-height: 60rpx;
  height: 60rpx;
  display: flex;
  align-items: center;
}

.control-btn {
  padding: 0;
  margin: 0;
  background-color: #0e9d60;
  color: white;
  border: none;
  border-radius: 8rpx;
  font-size: 26rpx;
  transition: all 0.3s;
  width: 100rpx;
  height: 60rpx;
  min-height: 60rpx;
  display: flex;
  align-items: center;
  justify-content: center;
  line-height: 1;
  box-sizing: border-box;
  flex-shrink: 0;
}

.control-btn:active {
  background-color: #0a643e;
  transform: scale(0.95);
}

.control-btn.btn-active {
  background-color: #f44336;
  color: white;
}

.control-btn.btn-active:active {
  background-color: #d32f2f;
}

.control-btn.btn-stopped {
  opacity: 0.6;
}

.chart-placeholder {
  width: 100%;
  height: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
  color: rgba(255, 255, 255, 0.5);
  font-size: 28rpx;
}

/* 响应式设计 */
@media (max-width: 1400px) {
  .content-card {
    flex-direction: column;
  }
  
  .right-component {
    width: 100%;
    margin-left: 0;
  }
  
  .left-up-component {
    flex-wrap: wrap;
  }
  
  .left-up-card1,
  .left-up-card2,
  .left-up-card3 {
    flex: 1 1 calc(50% - 10rpx);
    min-width: calc(50% - 10rpx);
  }
}

@media (max-width: 768px) {
  .page-content {
    padding: 30rpx;
  }
  
  .left-up-component {
    flex-direction: column;
  }
  
  .left-up-card1,
  .left-up-card2,
  .left-up-card3 {
    width: 100%;
  }
  
  .right-buttons {
    flex-direction: column;
    gap: 15rpx;
  }
  
  .btn {
    width: 100%;
  }
}
</style>