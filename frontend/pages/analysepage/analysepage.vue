<template>
  <layout>
    <view class="page-content">
      <!-- 顶部筛选区域 -->
      <view class="filter-section">
        <view class="page-header">
          <view class="header-left">
      <text class="page-title">详细分析</text>
            <text class="page-subtitle">选择用户与日期范围以查看更多信息。</text>
          </view>
          <view class="header-right">
            <view class="filter-controls">
              <view class="filter-item">
                <text class="filter-label">选择用户</text>
                <picker 
                  mode="selector" 
                  :range="userList" 
                  range-key="name"
                  :value="selectedUserIndex"
                  @change="onUserChange"
                >
                  <view class="picker-display">
                    {{ selectedUser ? selectedUser.name : '请选择用户' }}
                    <text class="picker-arrow">▼</text>
                  </view>
                </picker>
              </view>
              
              <view class="filter-item">
                <text class="filter-label">日期范围</text>
                <date-range-picker 
                  v-model="dateRange"
                  @change="onDateRangeChange"
                ></date-range-picker>
              </view>
              
              <button class="confirm-btn" @click="handleConfirm">确认</button>
              <button class="export-btn" @click="handleExport">导出报告</button>
            </view>
          </view>
        </view>
      </view>
      
      <!-- 实验信息区域 -->
      <view class="experiment-info-section">
        <!-- 实验对象卡片 -->
        <view class="info-card experiment-subject-card">
          <view class="card-title">实验对象</view>
          <view class="subject-info">
            <view class="info-item">
              <text class="info-label">姓名：</text>
              <text class="info-value">{{ experimentSubject.name }}</text>
            </view>
            <view class="info-item">
              <text class="info-label">身高：</text>
              <text class="info-value">{{ experimentSubject.height }}cm</text>
            </view>
            <view class="info-item">
              <text class="info-label">体重：</text>
              <text class="info-value">{{ experimentSubject.weight }}kg</text>
            </view>
            <view class="info-item">
              <text class="info-label">年龄：</text>
              <text class="info-value">{{ experimentSubject.age }}岁</text>
            </view>
            <view class="info-item">
              <text class="info-label">职业：</text>
              <text class="info-value">{{ experimentSubject.occupation }}</text>
            </view>
            <view class="info-item">
              <text class="info-label">体验时长：</text>
              <text class="info-value">{{ experimentSubject.duration }}</text>
            </view>
            <view class="info-item">
              <text class="info-label">体验模式：</text>
              <text class="info-value">{{ experimentSubject.mode }}</text>
            </view>
          </view>
        </view>
        
        <!-- 实验摘要卡片 -->
        <view class="info-card experiment-summary-card">
          <view class="card-title">实验摘要</view>
          <view class="summary-content">
            <view class="summary-text">
              <text>{{ experimentSummary.description }}</text>
            </view>
            <view class="experimenter-notes">
              <view class="notes-title">实验员备注</view>
              <view 
                v-for="(note, index) in experimentSummary.notes" 
                :key="index"
                class="note-item"
              >
                <text class="note-text">{{ note }}</text>
              </view>
              <view class="recorder-info">
                <text>记录员：{{ experimentSummary.recorder }}</text>
              </view>
            </view>
          </view>
        </view>
      </view>
      
      <!-- 关键指标区域 -->
      <view class="metrics-section">
        <view class="metric-card">
          <text class="metric-label">综合舒适度评分</text>
          <text class="metric-value">{{ keyMetrics.comfortScore }}</text>
        </view>
        <view class="metric-card">
          <text class="metric-label">平均心率</text>
          <text class="metric-value">{{ keyMetrics.averageHeartRate }}</text>
          <text class="metric-unit">bpm</text>
        </view>
        <view class="metric-card">
          <text class="metric-label">心率变异性</text>
          <text class="metric-value">{{ keyMetrics.heartRateVariability }}</text>
          <text class="metric-unit">ms</text>
        </view>
        <view class="metric-card">
          <text class="metric-label">肌电活动峰值</text>
          <text class="metric-value">{{ keyMetrics.emgPeak }}</text>
          <text class="metric-unit">μV</text>
        </view>
      </view>
      
      <!-- 图表和数据区域 -->
      <view class="charts-section">
        <!-- 左侧：肌电分析图和平均心率图 -->
        <view class="charts-left">
          <view class="chart-card">
            <view class="chart-title">肌电分析</view>
            <view class="chart-wrapper">
              <analysis-area-chart 
                :data="emgAnalysisData"
                :full-data="fullEMGAnalysisData"
                color="#0e9d60"
                :y-min="0"
                :y-max="200"
              ></analysis-area-chart>
            </view>
          </view>
          
          <view class="chart-card">
            <view class="chart-title">平均心率</view>
            <view class="chart-wrapper">
              <analysis-area-chart 
                :data="averageHeartRateData"
                :full-data="fullAverageHeartRateData"
                color="#FF8C42"
                :y-min="60"
                :y-max="120"
              ></analysis-area-chart>
            </view>
          </view>
        </view>
        
        <!-- 右侧：数据列表表格 -->
        <view class="charts-right">
          <view class="table-card">
            <view class="card-title">数据列表</view>
            <data-table 
              :columns="tableColumns"
              :data="tableData"
              :page-size="11"
              max-height="100%"
            ></data-table>
          </view>
        </view>
      </view>
      
      <!-- 底部图表区域 -->
      <view class="bottom-charts-section">
        <!-- 数据滤波肌电数据 -->
        <view class="chart-card">
          <view class="chart-title">数据滤波肌电数据</view>
          <view class="chart-wrapper">
            <analysis-area-chart 
              :data="filteredEMGData"
              :full-data="fullFilteredEMGData"
              color="#0e9d60"
              :y-min="0"
              :y-max="200"
            ></analysis-area-chart>
          </view>
        </view>
        
        <!-- 数据滤波心电数据 -->
        <view class="chart-card">
          <view class="chart-title">数据滤波心电数据</view>
          <view class="chart-wrapper">
            <analysis-area-chart 
              :data="filteredECGData"
              :full-data="fullFilteredECGData"
              color="#FF8C42"
              :y-min="60"
              :y-max="120"
            ></analysis-area-chart>
          </view>
        </view>
        
        <!-- 皮电活动强度分布图 -->
        <view class="chart-card heatmap-card">
          <view class="chart-title">皮电活动强度分布图</view>
          <view class="heatmap-wrapper">
            <body-heatmap 
              :data="heatmapData"
              :size="400"
            ></body-heatmap>
          </view>
        </view>
      </view>
    </view>
  </layout>
</template>

<script>
import layout from '@/component/layout/layout.vue'
import dateRangePicker from '@/component/date-range-picker/date-range-picker.vue'
import dataTable from '@/component/data-table/data-table.vue'
import lineChart from '@/component/chart/line-chart.vue'
import analysisAreaChart from '@/component/chart/analysis-area-chart.vue'
import bodyHeatmap from '@/component/heatmap/body-heatmap.vue'

export default {
  name: 'AnalysePage',
  components: {
    layout,
    dateRangePicker,
    dataTable,
    analysisAreaChart,
    bodyHeatmap
  },
  data() {
    return {
      // 用户列表
      userList: [
        { id: '001', name: '用户001' },
        { id: '002', name: '用户002' },
        { id: '003', name: '用户003' }
      ],
      selectedUserIndex: 0,
      selectedUser: null,
      
      // 日期范围
      dateRange: {
        start: '2025-10-24',
        end: '2025-12-10'
      },
      
      // 实验对象信息
      experimentSubject: {
        name: '张三',
        height: 178,
        weight: 70,
        age: 28,
        occupation: '企业白领',
        duration: '30分钟',
        mode: '全身按摩'
      },
      
      // 实验摘要
      experimentSummary: {
        description: '本实验共包含两个连续的干预阶段,总时长20分钟,流程严格执行如下: 全身低压指压按摩(00:00-10:00)操作描述:施术者施加轻柔、均勻的浅层压力(<2kg/cm²),旨在诱导机体放松及副交感神经激活。目的:建立低强度刺激下的肌电基准。',
        notes: [
          '受试者在低压按摩进行至第4分钟时,斜方肌肌电值出现显著下降,主观反馈"感到困倦"。',
          '传感器信号在全过程中保持良好,信噪比符合分析要求。'
        ],
        recorder: '王五'
      },
      
      // 关键指标
      keyMetrics: {
        comfortScore: 88,
        averageHeartRate: 77,
        heartRateVariability: 65,
        emgPeak: 120
      },
      
      // 平均心率图表数据（面积图）
      averageHeartRateData: [],
      fullAverageHeartRateData: [],
      
      // 肌电分析图表数据（面积图）
      emgAnalysisData: [],
      fullEMGAnalysisData: [],
      
      // 表格数据
      tableColumns: [
        { key: 'sessionTime', title: '会话时间', width: '25%' },
        { key: 'emgPeak', title: '肌电峰值', width: '25%' },
        { key: 'avgHeartRate', title: '平均心率', width: '25%' },
        { key: 'comfort', title: '舒适度', width: '25%' }
      ],
      tableData: [],
      
      // 滤波数据
      filteredEMGData: [],
      fullFilteredEMGData: [],
      filteredECGData: [],
      fullFilteredECGData: [],
      
      // 热力图数据
      heatmapData: {
        head: 50,
        chest: 85,
        abdomen: 70,
        leftArm: 60,
        rightArm: 60,
        leftLeg: 55,
        rightLeg: 55,
        back: 75
      },
      // 数据处理选项
      processOptions: []
    }
  },
  onLoad(options) {
    // 接收页面参数
    if (options.processOptions) {
      try {
        this.processOptions = JSON.parse(decodeURIComponent(options.processOptions))
        console.log('接收到的数据处理选项:', this.processOptions)
        
        // 根据处理选项应用数据处理
        this.applyDataProcessing(this.processOptions)
      } catch (e) {
        console.error('解析处理选项失败:', e)
      }
    }
    
    // 检查是否有采集的数据
    if (options.hasData === 'true') {
      this.loadCollectedData()
    }
  },
  mounted() {
    this.initData()
  },
  methods: {
    // 初始化数据
    initData() {
      this.selectedUser = this.userList[this.selectedUserIndex]
      this.generateChartData()
      this.generateTableData()
      this.generateFilteredData()
    },
    
    // 应用数据处理
    applyDataProcessing(options) {
      // 先加载数据
      this.loadCollectedData()
      
      // 根据选择的处理选项应用不同的处理
      if (options.includes('filter')) {
        // 数据滤波
        this.applyFilter()
      }
      if (options.includes('rectify')) {
        // 整流
        this.applyRectify()
      }
      if (options.includes('smooth')) {
        // 平滑过滤
        this.applySmooth()
      }
      if (options.includes('normalize')) {
        // 幅度归一化
        this.applyNormalize()
      }
      if (options.includes('integrate')) {
        // 积分
        this.applyIntegrate()
      }
      
      uni.showToast({
        title: '数据处理完成',
        icon: 'success',
        duration: 2000
      })
    },
    
    // 加载采集的数据
    loadCollectedData() {
      // 从本地存储获取最新采集的数据
      const savedDataList = uni.getStorageSync('collectedDataList') || []
      if (savedDataList.length > 0) {
        const latestData = savedDataList[savedDataList.length - 1]
        
        // 更新页面数据
        if (latestData.heartRateData && latestData.heartRateData.length > 0) {
          this.fullAverageHeartRateData = latestData.heartRateData
          this.averageHeartRateData = latestData.heartRateData.slice(0, 50)
        }
        
        if (latestData.emgData && latestData.emgData.length > 0) {
          this.fullEMGAnalysisData = latestData.emgData
          this.emgAnalysisData = latestData.emgData.slice(0, 50)
        }
        
        if (latestData.metrics) {
          this.keyMetrics = {
            comfortScore: this.keyMetrics.comfortScore,
            averageHeartRate: latestData.metrics.averageHeartRate || this.keyMetrics.averageHeartRate,
            heartRateVariability: this.keyMetrics.heartRateVariability,
            emgPeak: latestData.metrics.emgPeak || this.keyMetrics.emgPeak
          }
        }
        
        // 更新实验对象信息
        this.experimentSubject.duration = latestData.duration || this.experimentSubject.duration
        
        console.log('已加载采集的数据:', latestData)
      }
    },
    
    // 应用滤波
    applyFilter() {
      // 对数据进行滤波处理
      if (this.fullEMGAnalysisData.length > 0) {
        this.fullFilteredEMGData = this.movingAverageFilter(this.fullEMGAnalysisData, 5)
        this.filteredEMGData = this.fullFilteredEMGData.slice(0, 50)
      }
      
      if (this.fullAverageHeartRateData.length > 0) {
        this.fullFilteredECGData = this.movingAverageFilter(this.fullAverageHeartRateData, 3)
        this.filteredECGData = this.fullFilteredECGData.slice(0, 50)
      }
    },
    
    // 应用整流
    applyRectify() {
      if (this.fullFilteredEMGData.length > 0) {
        this.fullFilteredEMGData = this.fullFilteredEMGData.map(v => Math.abs(v))
        this.filteredEMGData = this.fullFilteredEMGData.slice(0, 50)
      }
    },
    
    // 应用平滑
    applySmooth() {
      if (this.fullFilteredEMGData.length > 0) {
        this.fullFilteredEMGData = this.movingAverageFilter(this.fullFilteredEMGData, 10)
        this.filteredEMGData = this.fullFilteredEMGData.slice(0, 50)
      }
      
      if (this.fullFilteredECGData.length > 0) {
        this.fullFilteredECGData = this.movingAverageFilter(this.fullFilteredECGData, 5)
        this.filteredECGData = this.fullFilteredECGData.slice(0, 50)
      }
    },
    
    // 应用归一化
    applyNormalize() {
      if (this.fullFilteredEMGData.length > 0) {
        const maxEMG = Math.max(...this.fullFilteredEMGData)
        const minEMG = Math.min(...this.fullFilteredEMGData)
        const rangeEMG = maxEMG - minEMG || 1
        
        this.fullFilteredEMGData = this.fullFilteredEMGData.map(v => 
          ((v - minEMG) / rangeEMG) * 200 - 100  // 归一化到 -100 到 100
        )
        this.filteredEMGData = this.fullFilteredEMGData.slice(0, 50)
      }
    },
    
    // 应用积分
    applyIntegrate() {
      if (this.fullFilteredEMGData.length > 0) {
        let sum = 0
        this.fullFilteredEMGData = this.fullFilteredEMGData.map(v => {
          sum += v
          return sum
        })
        this.filteredEMGData = this.fullFilteredEMGData.slice(0, 50)
      }
    },
    
    // 移动平均滤波
    movingAverageFilter(data, windowSize) {
      const filtered = []
      const halfWindow = Math.floor(windowSize / 2)
      
      for (let i = 0; i < data.length; i++) {
        let sum = 0
        let count = 0
        
        for (let j = Math.max(0, i - halfWindow); j <= Math.min(data.length - 1, i + halfWindow); j++) {
          sum += data[j]
          count++
        }
        
        filtered.push(sum / count)
      }
      
      return filtered
    },
    
    // 生成图表数据
    generateChartData() {
      // 生成平均心率数据（面积图，类似主页的心率数据）
      this.fullAverageHeartRateData = this.generateHeartRateData(100)
      this.averageHeartRateData = this.fullAverageHeartRateData.slice(0, 50)
      
      // 生成肌电分析数据（面积图，类似主页的肌电数据）
      this.fullEMGAnalysisData = this.generateEMGData(100)
      this.emgAnalysisData = this.fullEMGAnalysisData.slice(0, 50)
    },
    
    // 生成心率数据（符合生理特征）
    generateHeartRateData(count) {
      const data = []
      const baseRate = 75 // 基础心率
      
      for (let i = 0; i < count; i++) {
        const progress = i / count
        
        // 模拟心率变化：初始上升，中间平稳，后期略有下降
        let trend = 0
        if (progress < 0.2) {
          // 前20%：逐渐上升
          trend = progress * 10
        } else if (progress < 0.8) {
          // 中间60%：平稳期
          trend = 2 + Math.sin(progress * Math.PI * 4) * 1
        } else {
          // 后20%：逐渐下降
          trend = (1 - progress) * 5
        }
        
        // 添加生理性波动
        const variation = Math.sin(i * 0.15) * 3 + Math.cos(i * 0.23) * 2
        const noise = (Math.random() - 0.5) * 4
        
        const value = baseRate + trend + variation + noise
        data.push(Math.max(60, Math.min(120, Math.round(value))))
      }
      
      return data
    },
    
    // 生成肌电数据（符合生理特征）
    generateEMGData(count) {
      const data = []
      const baseline = 30 // 基线噪声
      
      for (let i = 0; i < count; i++) {
        const progress = i / count
        
        // 模拟肌电活动：三个爆发期
        let activity = baseline
        
        // 第一个爆发期（20%-30%）
        if (progress >= 0.2 && progress <= 0.3) {
          const burstProgress = (progress - 0.2) / 0.1
          activity = baseline + Math.sin(burstProgress * Math.PI) * 80 + Math.random() * 30
        }
        // 第二个爆发期（45%-55%）
        else if (progress >= 0.45 && progress <= 0.55) {
          const burstProgress = (progress - 0.45) / 0.1
          activity = baseline + Math.sin(burstProgress * Math.PI) * 100 + Math.random() * 40
        }
        // 第三个爆发期（70%-80%）
        else if (progress >= 0.7 && progress <= 0.8) {
          const burstProgress = (progress - 0.7) / 0.1
          activity = baseline + Math.sin(burstProgress * Math.PI) * 90 + Math.random() * 35
        }
        // 安静期：只有基线噪声
        else {
          activity = baseline + (Math.random() - 0.5) * 10
        }
        
        // 添加高频波动
        const highFreq = Math.sin(i * 0.5) * 5 + Math.cos(i * 0.7) * 3
        
        const value = activity + highFreq
        data.push(Math.max(10, Math.min(200, Math.round(value))))
      }
      
      return data
    },
    
    // 生成表格数据
    generateTableData() {
      const times = [
        '10:30', '10:33', '10:36', '10:39', '10:42', 
        '10:45', '10:48', '10:51', '10:53', '10:56',
        '10:59', '11:02', '11:05', '11:08', '11:11',
        '11:14', '11:17', '11:20', '11:23', '11:26',
        '11:29', '11:32', '11:35', '11:38', '11:41'
      ]
      
      // 生成更丰富的数据，包含变化
      this.tableData = times.map((time, index) => {
        const baseEMG = 120
        const baseHR = 77
        const baseComfort = 80
        
        // 添加一些变化
        const variation = Math.sin(index * 0.3) * 15
        const emgPeak = Math.round(baseEMG + variation)
        const heartRate = Math.round(baseHR + variation * 0.3)
        const comfort = Math.round(baseComfort + variation * 0.2)
        
        return {
          sessionTime: time,
          emgPeak: `${emgPeak} μV`,
          avgHeartRate: `${heartRate} bpm`,
          comfort: `${Math.max(60, Math.min(100, comfort))}%`
        }
      })
    },
    
    // 生成滤波数据
    generateFilteredData() {
      // 生成滤波后的肌电数据（更平滑）
      const emgPoints = 100
      this.fullFilteredEMGData = []
      for (let i = 0; i < emgPoints; i++) {
        const value = 30 + Math.sin(i * 0.2) * 50 + Math.cos(i * 0.15) * 30 + Math.random() * 20
        this.fullFilteredEMGData.push(Math.max(10, Math.min(180, Math.round(value))))
      }
      this.filteredEMGData = this.fullFilteredEMGData.slice(0, 50)
      
      // 生成滤波后的心电数据
      this.fullFilteredECGData = []
      for (let i = 0; i < emgPoints; i++) {
        const value = 70 + Math.sin(i * 0.1) * 15 + Math.cos(i * 0.08) * 10 + Math.random() * 8
        this.fullFilteredECGData.push(Math.max(60, Math.min(110, Math.round(value))))
      }
      this.filteredECGData = this.fullFilteredECGData.slice(0, 50)
    },
    
    // 用户选择变化
    onUserChange(e) {
      this.selectedUserIndex = e.detail.value
      this.selectedUser = this.userList[this.selectedUserIndex]
      // TODO: 加载该用户的数据
      this.loadUserData()
    },
    
    // 日期范围变化
    onDateRangeChange(range) {
      this.dateRange = range
      // TODO: 根据日期范围加载数据
    },
    
    // 确认按钮
    handleConfirm() {
      uni.showToast({
        title: '数据加载中...',
        icon: 'loading',
        duration: 1500
      })
      
      // TODO: 调用API加载数据
      setTimeout(() => {
        this.loadUserData()
        uni.showToast({
          title: '数据加载完成',
          icon: 'success'
        })
      }, 1500)
    },
    
    // 导出报告
    handleExport() {
      uni.showModal({
        title: '导出报告',
        content: '导出功能将在后续版本中实现',
        showCancel: false
      })
    },
    
    // 加载用户数据（为API对接预留）
    async loadUserData() {
      // TODO: 替换为真实API调用
      // const response = await uni.request({
      //   url: '/api/analysis/data',
      //   method: 'GET',
      //   data: {
      //     userId: this.selectedUser.id,
      //     startDate: this.dateRange.start,
      //     endDate: this.dateRange.end
      //   }
      // })
      // this.updateDataFromAPI(response.data)
      
      // 当前使用模拟数据
      this.generateChartData()
      this.generateTableData()
      this.generateFilteredData()
    },
    
    // 从API更新数据（为API对接预留）
    updateDataFromAPI(apiData) {
      // TODO: 根据API返回的数据更新页面数据
      // this.experimentSubject = apiData.subject
      // this.experimentSummary = apiData.summary
      // this.keyMetrics = apiData.metrics
      // this.averageHeartRateData = apiData.averageHeartRate
      // this.fullAverageHeartRateData = apiData.fullAverageHeartRate
      // this.emgAnalysisData = apiData.emgAnalysis
      // this.fullEMGAnalysisData = apiData.fullEMGAnalysis
      // this.tableData = apiData.tableData
      // this.filteredEMGData = apiData.filteredEMG
      // this.filteredECGData = apiData.filteredECG
      // this.heatmapData = apiData.heatmap
    }
  }
}
</script>

<style scoped>
.page-content {
  padding: 50rpx;
  min-height: calc(100vh - 110rpx);
  width: 100%;
  box-sizing: border-box;
}

/* 顶部筛选区域 */
.filter-section {
  margin-bottom: 30rpx;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 40rpx;
}

.header-left {
  flex: 0 0 auto;
}

.page-title {
  font-size: 48rpx;
  font-weight: bold;
  color: rgba(255, 255, 255, 0.95);
  display: block;
  margin-bottom: 15rpx;
}

.page-subtitle {
  font-size: 26rpx;
  color: rgba(255, 255, 255, 0.7);
  display: block;
}

.header-right {
  flex: 1;
  min-width: 0;
}

.filter-controls {
  display: flex;
  align-items: center;
  gap: 20rpx;
  flex-wrap: wrap;
}

.filter-item {
  display: flex;
  flex-direction: column;
  gap: 10rpx;
}

.filter-label {
  font-size: 24rpx;
  color: rgba(255, 255, 255, 0.8);
}

.picker-display {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12rpx 20rpx;
  background-color: rgba(255, 255, 255, 0.1);
  border: 1rpx solid rgba(255, 255, 255, 0.2);
  border-radius: 8rpx;
  min-width: 200rpx;
  color: rgba(255, 255, 255, 0.9);
  font-size: 26rpx;
}

.picker-arrow {
  font-size: 20rpx;
  color: rgba(255, 255, 255, 0.7);
  margin-left: 10rpx;
}

.confirm-btn,
.export-btn {
  padding: 12rpx 30rpx;
  background-color: #0e9d60;
  color: white;
  border: none;
  border-radius: 8rpx;
  font-size: 26rpx;
  cursor: pointer;
  height: 60rpx;
  display: flex;
  align-items: center;
  justify-content: center;
}

.confirm-btn:active,
.export-btn:active {
  background-color: #0a643e;
}

/* 实验信息区域 */
.experiment-info-section {
  display: flex;
  gap: 30rpx;
  margin-bottom: 30rpx;
  width: 100%;
}

.info-card {
  flex: 1;
  border-radius: 12rpx;
  background-color: rgba(18, 67, 53, 1);
  padding: 30rpx;
  box-shadow: 0 2rpx 12rpx rgba(0, 0, 0, 0.2);
  border: 1rpx solid rgba(255, 255, 255, 0.1);
}

.card-title {
  font-size: 30rpx;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.9);
  margin-bottom: 25rpx;
  padding-bottom: 15rpx;
  border-bottom: 1rpx solid rgba(255, 255, 255, 0.1);
}

.subject-info {
  display: flex;
  flex-direction: column;
  gap: 20rpx;
}

.info-item {
  display: flex;
  align-items: center;
}

.info-label {
  font-size: 26rpx;
  color: rgba(255, 255, 255, 0.7);
  min-width: 120rpx;
}

.info-value {
  font-size: 28rpx;
  color: rgba(255, 255, 255, 0.9);
  font-weight: 500;
}

.summary-content {
  display: flex;
  flex-direction: column;
  gap: 25rpx;
}

.summary-text {
  font-size: 26rpx;
  color: rgba(255, 255, 255, 0.8);
  line-height: 1.8;
}

.experimenter-notes {
  margin-top: 20rpx;
}

.notes-title {
  font-size: 28rpx;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.9);
  margin-bottom: 15rpx;
}

.note-item {
  margin-bottom: 15rpx;
  padding-left: 20rpx;
  position: relative;
}

.note-item::before {
  content: '•';
  position: absolute;
  left: 0;
  color: #0e9d60;
}

.note-text {
  font-size: 26rpx;
  color: rgba(255, 255, 255, 0.8);
  line-height: 1.6;
}

.recorder-info {
  margin-top: 20rpx;
  padding-top: 15rpx;
  border-top: 1rpx solid rgba(255, 255, 255, 0.1);
  font-size: 24rpx;
  color: rgba(255, 255, 255, 0.6);
}

/* 关键指标区域 */
.metrics-section {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20rpx;
  margin-bottom: 30rpx;
  width: 100%;
}

.metric-card {
  border-radius: 12rpx;
  background-color: rgba(18, 67, 53, 1);
  padding: 30rpx;
  box-shadow: 0 2rpx 12rpx rgba(0, 0, 0, 0.2);
  border: 1rpx solid rgba(255, 255, 255, 0.1);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 15rpx;
}

.metric-label {
  font-size: 26rpx;
  color: rgba(255, 255, 255, 0.7);
  text-align: center;
}

.metric-value {
  font-size: 48rpx;
  font-weight: bold;
  color: rgba(255, 255, 255, 0.95);
  text-align: center;
}

.metric-unit {
  font-size: 24rpx;
  color: rgba(255, 255, 255, 0.6);
}

/* 图表和数据区域 */
.charts-section {
  display: flex;
  gap: 30rpx;
  margin-bottom: 30rpx;
  align-items: stretch;
  width: 100%;
}

.charts-left {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 20rpx;
  min-width: 0;
}

.charts-right {
  flex: 0 0 35%;
  max-width: 500rpx;
  min-width: 400rpx;
  display: flex;
  flex-direction: column;
  min-width: 0;
}

.chart-card {
  border-radius: 12rpx;
  background-color: rgba(18, 67, 53, 1);
  padding: 24rpx;
  box-shadow: 0 2rpx 12rpx rgba(0, 0, 0, 0.2);
  border: 1rpx solid rgba(255, 255, 255, 0.1);
  display: flex;
  flex-direction: column;
  flex: 1;
  min-height: 0;
  min-width: 0;
  width: 100%;
  box-sizing: border-box;
}

.chart-title {
  font-size: 30rpx;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.9);
  margin-bottom: 20rpx;
  flex-shrink: 0;
}

.chart-wrapper {
  flex: 1;
  min-height: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
}

.table-card {
  border-radius: 12rpx;
  background-color: rgba(18, 67, 53, 1);
  padding: 24rpx;
  box-shadow: 0 2rpx 12rpx rgba(0, 0, 0, 0.2);
  border: 1rpx solid rgba(255, 255, 255, 0.1);
  display: flex;
  flex-direction: column;
  flex: 1;
  min-height: 0;
  height: 100%;
}

/* 底部图表区域 */
.bottom-charts-section {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 30rpx;
  margin-top: 20rpx;
  width: 100%;
  min-width: 0;
  box-sizing: border-box;
}

.bottom-charts-section .chart-card {
  display: flex;
  flex-direction: column;
  min-height: 400rpx;
  min-width: 0;
  width: 100%;
  overflow: hidden;
}

.heatmap-card {
  min-height: 500rpx;
  min-width: 0;
  width: 100%;
}

.heatmap-wrapper {
  width: 100%;
  min-height: 400rpx;
  height: 400rpx;
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
  min-width: 0;
}

/* 响应式设计 */
@media (max-width: 1600px) {
  .charts-right {
    flex: 0 0 40%;
    max-width: 600rpx;
  }
  
  .metrics-section {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .bottom-charts-section {
    grid-template-columns: repeat(2, 1fr);
    grid-template-rows: auto auto;
  }
  
  .bottom-charts-section .chart-card:first-child,
  .bottom-charts-section .chart-card:nth-child(2) {
    grid-column: span 1;
  }
  
  .heatmap-card {
    grid-column: 1 / -1;
    grid-row: 2;
  }
}

@media (max-width: 1200px) {
  .charts-section {
    flex-direction: column;
  }
  
  .charts-left {
    width: 100%;
  }
  
  .charts-right {
    width: 100%;
    max-width: 100%;
    flex: 1;
  }
  
  .metrics-section {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .bottom-charts-section {
    grid-template-columns: repeat(2, 1fr);
    grid-template-rows: auto auto;
  }
  
  .bottom-charts-section .chart-card:first-child,
  .bottom-charts-section .chart-card:nth-child(2) {
    grid-column: span 1;
  }
  
  .heatmap-card {
    grid-column: 1 / -1;
    grid-row: 2;
  }
}

@media (max-width: 768px) {
  .page-content {
    padding: 30rpx;
  }
  
  .page-header {
    flex-direction: column;
  }
  
  .filter-controls {
    width: 100%;
    flex-direction: column;
  }
  
  .filter-item {
    width: 100%;
  }
  
  .experiment-info-section {
    flex-direction: column;
  }
  
  .charts-section {
    flex-direction: column;
  }
  
  .charts-right {
    width: 100%;
    max-width: 100%;
  }
  
  .metrics-section {
    grid-template-columns: 1fr;
  }
  
  .bottom-charts-section {
    grid-template-columns: 1fr;
    grid-template-rows: auto;
  }
  
  .bottom-charts-section .chart-card {
    grid-column: 1;
    grid-row: auto;
  }
  
  .heatmap-card {
    grid-column: 1;
    grid-row: auto;
  }
  
  .chart-wrapper {
    min-height: 200rpx;
  }
}
</style>
