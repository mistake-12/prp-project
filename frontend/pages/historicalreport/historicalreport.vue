<template>
  <layout>
    <view class="page-content">
      <!-- 顶部标题与提示 -->
      <view class="page-header">
        <view>
          <text class="page-title">历史报告</text>
          <text class="page-subtitle">选择用户与日期范围以查看历史报告。</text>
        </view>
        <view class="header-actions">
          <button class="action-btn" @click="handlePrint">
            <text class="action-icon">🖨️</text>
            <text>打印</text>
          </button>
          <button class="action-btn" @click="handleExport">
            <text class="action-icon">📄</text>
            <text>导出为PDF</text>
          </button>
          <button class="action-btn" @click="handleAIService">
            <text class="action-icon">🤖</text>
            <text>AI在线服务</text>
          </button>
          <button class="action-btn" @click="handleFeedback">
            <text class="action-icon">📣</text>
            <text>报告问题反馈</text>
          </button>
        </view>
      </view>

      <view class="content-grid">
        <!-- 左侧筛选与列表 -->
        <view class="left-panel">
          <view class="filter-card">
            <view class="filter-row">
              <view class="filter-item">
                <text class="filter-label">选择用户</text>
                <picker mode="selector" :range="userList" range-key="name" :value="selectedUserIndex" @change="onUserChange">
                  <view class="picker-display">
                    <text>{{ currentUser ? currentUser.name : '请选择用户' }}</text>
                    <text class="picker-arrow">▼</text>
                  </view>
                </picker>
              </view>
              <view class="filter-item search-item">
                <text class="filter-label">搜索用户/报告</text>
                <view class="search-box">
                  <text class="search-icon">🔍</text>
                  <input
                    class="search-input"
                    v-model="searchKeyword"
                    placeholder="输入姓名或关键字"
                    confirm-type="search"
                    @confirm="handleSearch"
                    @input="handleSearch"
                  />
                </view>
              </view>
            </view>

            <view class="date-row">
              <view class="filter-item">
                <text class="filter-label">开始日期</text>
                <picker mode="date" :value="dateRange.start" @change="onStartDateChange">
                  <view class="picker-display">
                    <text>{{ dateRange.start }}</text>
                    <text class="picker-arrow">▼</text>
                  </view>
                </picker>
              </view>
              <view class="filter-item">
                <text class="filter-label">结束日期</text>
                <picker mode="date" :value="dateRange.end" @change="onEndDateChange">
                  <view class="picker-display">
                    <text>{{ dateRange.end }}</text>
                    <text class="picker-arrow">▼</text>
                  </view>
                </picker>
              </view>
            </view>
            
            <!-- 快速日期选择 -->
            <view class="quick-date-row">
              <text class="quick-date-label">快速选择：</text>
              <view class="quick-date-buttons">
                <button class="quick-date-btn" @click="selectQuickDate('today')">今天</button>
                <button class="quick-date-btn" @click="selectQuickDate('week')">最近7天</button>
                <button class="quick-date-btn" @click="selectQuickDate('month')">最近30天</button>
                <button class="quick-date-btn" @click="selectQuickDate('3months')">最近3个月</button>
              </view>
            </view>
          </view>

          <view class="list-card">
            <view class="list-header">
              <text class="list-title">报告列表</text>
              <view class="sort-controls">
                <picker mode="selector" :range="sortOptions" range-key="label" :value="currentSortIndex" @change="onSortChange">
                  <view class="sort-btn">
                    <text class="sort-icon">🔀</text>
                    <text class="sort-text">排序</text>
                  </view>
                </picker>
              </view>
            </view>
            <view v-if="listLoading" class="loading-text">加载中...</view>
            <view v-else-if="!visibleReports.length" class="empty-text">
              <text class="empty-icon">📋</text>
              <text class="empty-main-text">暂无报告</text>
              <text class="empty-hint-text">请调整筛选条件或选择其他日期范围</text>
            </view>
            <scroll-view v-else scroll-y class="report-list">
              <view
                v-for="item in visibleReports"
                :key="item.id"
                class="report-item"
                :class="{ active: selectedReport && selectedReport.id === item.id }"
                @click="handleReportClick(item)"
              >
                <view class="report-left">
                  <image 
                    class="avatar" 
                    :src="getAvatarUrl(item)" 
                    mode="aspectFill"
                    :lazy-load="true"
                    @error="handleImageError(item.id)"
                  />
                  <view class="report-texts">
                    <text class="report-title">{{ item.title }}</text>
                    <text class="report-subtitle">{{ item.name }}</text>
                  </view>
                </view>
                <text class="report-date">{{ item.date }}</text>
              </view>
            </scroll-view>
          </view>
        </view>

        <!-- 右侧详情 -->
        <view class="right-panel">
          <view class="summary-card">
            <view v-if="selectedReport" class="chip-row">
              <view class="chip">{{ currentUser ? currentUser.name : '未选择用户' }}</view>
              <view class="chip">{{ dateRange.start }} - {{ dateRange.end }}</view>
            </view>
            <view v-if="detailLoading" class="loading-text detail-loading">报告详情加载中...</view>
            <view v-else-if="!selectedReport" class="empty-text">请选择左侧报告查看详情</view>
            <view v-else class="summary-body">
              <view class="summary-block">
                <text class="block-title">执行摘要</text>
                <text class="block-content">{{ selectedReport.summary }}</text>
              </view>
              <view class="info-grid">
                <view class="info-card">
                  <text class="info-title">患者详情</text>
                  <view class="info-line"><text class="info-label">姓名：</text><text class="info-value">{{ selectedReport.name }}</text></view>
                  <view class="info-line"><text class="info-label">年龄：</text><text class="info-value">{{ selectedReport.age }}</text></view>
                  <view class="info-line"><text class="info-label">职业：</text><text class="info-value">{{ selectedReport.job }}</text></view>
                  <view class="info-line"><text class="info-label">体验时长：</text><text class="info-value">{{ selectedReport.duration }}</text></view>
                </view>
                <view class="info-card comfort-card">
                  <view class="comfort-header">
                    <text class="info-title">阶段舒适度平均分</text>
                    <view v-if="comfortStatus" class="comfort-status-badge" :style="{ backgroundColor: comfortStatus.bgColor, borderColor: comfortStatus.borderColor }">
                      <view class="status-dot" :style="{ backgroundColor: comfortStatus.color }"></view>
                      <text class="status-text" :style="{ color: comfortStatus.color }">{{ comfortStatus.text }}</text>
                    </view>
                  </view>
                  <view class="comfort-content">
                    <view class="metric-row">
                      <text class="metric-value" :style="{ color: comfortStatus ? comfortStatus.color : 'rgba(255, 255, 255, 0.95)' }">{{ selectedReport.comfort }}</text>
                      <text class="metric-unit">%</text>
                    </view>
                    <view class="comfort-progress">
                      <view class="progress-bar">
                        <view 
                          class="progress-fill" 
                          :style="{ 
                            width: selectedReport.comfort + '%',
                            backgroundColor: comfortStatus ? comfortStatus.color : '#34c759'
                          }"
                        ></view>
                      </view>
                      <view class="progress-labels">
                        <text class="progress-label">0</text>
                        <text class="progress-label">50</text>
                        <text class="progress-label">100</text>
                      </view>
                    </view>
                  </view>
                </view>
                <view class="info-card">
                  <text class="info-title">心率变异性</text>
                  <view class="metric-row">
                    <text class="metric-value">{{ selectedReport.hrv }}</text>
                    <text class="metric-unit">ms</text>
                  </view>
                </view>
                <view class="info-card">
                  <text class="info-title">肌电活动峰值</text>
                  <view class="metric-row">
                    <text class="metric-value">{{ selectedReport.emgPeak }}</text>
                    <text class="metric-unit">μV</text>
                  </view>
                </view>
              </view>
            </view>
          </view>

          <view class="preview-row">
            <button class="primary-btn" :disabled="!selectedReport" @click="openHighRes">点击查看超清图</button>
          </view>
        </view>
      </view>
    </view>

    <!-- AI在线服务弹窗 -->
    <!-- <ai-service-modal
      :visible="showAIModal"
      :report-info="selectedReport"
      @close="showAIModal = false"
    ></ai-service-modal> -->

    <!-- 打印设置弹窗 -->
    <!-- <print-settings-modal
      :visible="showPrintModal"
      :report-info="selectedReport"
      @close="showPrintModal = false"
      @confirm="handlePrintConfirm"
    ></print-settings-modal> -->
  </layout>
</template>

<script>
import layout from '@/component/layout/layout.vue'
// import aiServiceModal from '@/component/ai-service/ai-service-modal.vue'
// import printSettingsModal from '@/component/print-settings/print-settings-modal.vue'

// 常量定义
const SEARCH_DEBOUNCE_TIME = 300 // 搜索防抖时间（毫秒）
const DOUBLE_CLICK_TIME = 350 // 双击时间间隔（毫秒）
const MAX_DATE_RANGE_DAYS = 365 // 最大日期范围（天）
const SORT_OPTIONS = {
  DATE_DESC: { key: 'date', order: 'desc', label: '日期降序' },
  DATE_ASC: { key: 'date', order: 'asc', label: '日期升序' },
  COMFORT_DESC: { key: 'comfort', order: 'desc', label: '舒适度降序' },
  COMFORT_ASC: { key: 'comfort', order: 'asc', label: '舒适度升序' },
  NAME_ASC: { key: 'name', order: 'asc', label: '姓名升序' }
}

export default {
  components: {
    layout,
    // aiServiceModal,
    // printSettingsModal
  },
  data() {
    return {
      userList: [
        { id: 'u1', name: '张三' },
        { id: 'u2', name: '李四' },
        { id: 'u3', name: '王五' }
      ],
      allReports: [],
      visibleReports: [],
      selectedReport: null,
      selectedUserIndex: 0,
      searchKeyword: '',
      dateRange: {
        start: '2025-10-24',
        end: '2025-12-10'
      },
      listLoading: false,
      detailLoading: false,
      lastClick: {
        id: '',
        time: 0
      },
      searchTimer: null,
      enableMockFallback: true,
      showAIModal: false,
      showPrintModal: false,
      // 新增状态
      sortBy: 'date',
      sortOrder: 'desc',
      showQuickDateMenu: false,
      imageLoadErrors: {} // 图片加载错误记录
    }
  },
  computed: {
    currentUser() {
      return this.userList[this.selectedUserIndex] || null
    },
    // 排序选项
    sortOptions() {
      return Object.values(SORT_OPTIONS)
    },
    // 当前排序索引
    currentSortIndex() {
      const current = this.sortOptions.find(
        opt => opt.key === this.sortBy && opt.order === this.sortOrder
      )
      return current ? this.sortOptions.indexOf(current) : 0
    },
    // 舒适度状态信息
    comfortStatus() {
      if (!this.selectedReport) return null
      const value = this.selectedReport.comfort
      if (value >= 80) {
        return {
          text: '优秀',
          color: '#34c759',
          bgColor: 'rgba(52, 199, 89, 0.15)',
          borderColor: 'rgba(52, 199, 89, 0.3)'
        }
      } else if (value >= 60) {
        return {
          text: '良好',
          color: '#ff9500',
          bgColor: 'rgba(255, 149, 0, 0.15)',
          borderColor: 'rgba(255, 149, 0, 0.3)'
        }
      } else {
        return {
          text: '一般',
          color: '#ff3b30',
          bgColor: 'rgba(255, 59, 48, 0.15)',
          borderColor: 'rgba(255, 59, 48, 0.3)'
        }
      }
    }
  },
  watch: {
    // 监听排序变化
    sortBy() {
      if (this.visibleReports.length) {
        this.sortReports()
      }
    },
    sortOrder() {
      if (this.visibleReports.length) {
        this.sortReports()
      }
    }
  },
  mounted() {
    this.fetchReports()
  },
  beforeDestroy() {
    if (this.searchTimer) clearTimeout(this.searchTimer)
  },
  methods: {
    async fetchReports() {
      this.listLoading = true
      this.detailLoading = true
      try {
        const res = await uniCloud.callFunction({
          name: 'history-report',
          data: {
            action: 'list',
            userId: this.currentUser ? this.currentUser.id : '',
            keyword: this.searchKeyword.trim(),
            startDate: this.dateRange.start,
            endDate: this.dateRange.end
          }
        })
        const list = (res.result && res.result.data) || []
        this.allReports = Array.isArray(list) ? list : []
      } catch (err) {
        console.warn('fetchReports failed, fallback to mock', err)
        if (this.enableMockFallback) {
          this.allReports = this.getMockReports()
          uni.showToast({ title: '使用本地数据', icon: 'none' })
        } else {
          uni.showToast({ title: '加载失败', icon: 'none' })
        }
      }

      const { start, end } = this.dateRange
      const startTime = new Date(start).getTime()
      const endTime = new Date(end).getTime()
      const keyword = this.searchKeyword.trim().toLowerCase()
      this.visibleReports = this.allReports.filter((item) => {
        const inUser = !this.currentUser || item.userId === this.currentUser.id
        const itemTime = new Date((item.date || '').replace(/-/g, '/')).getTime()
        const inDate = (!isNaN(startTime) ? itemTime >= startTime : true) && (!isNaN(endTime) ? itemTime <= endTime + 24 * 60 * 60 * 1000 : true)
        const title = (item.title || '').toLowerCase()
        const name = (item.name || '').toLowerCase()
        const inSearch = !keyword || name.includes(keyword) || title.includes(keyword)
        return inUser && inDate && inSearch
      })
      
      // 应用排序
      this.sortReports()
      
      this.listLoading = false
      if (this.visibleReports.length) {
        this.selectReport(this.visibleReports[0])
      } else {
        this.selectedReport = null
        this.detailLoading = false
      }
    },
    getMockReports() {
      return [
        { id: 'r1', userId: 'u1', name: '张三', title: '舒适度报告_指压按摩10.5', date: '2025-10-24 12:30', avatar: '/static/images/avatar.png', summary: '对受试者张三进行 10 分钟的全身低压指压按摩，过程中无不适反馈。', comfort: 82, hrv: 65, emgPeak: 120, age: 28, job: '主管', duration: '30分钟' },
        { id: 'r2', userId: 'u1', name: '张三', title: '舒适度报告_张三10.5', date: '2025-10-28 17:30', avatar: '/static/images/avatar.png', summary: '轻度按压，肌电波动平稳。', comfort: 80, hrv: 62, emgPeak: 118, age: 28, job: '主管', duration: '30分钟' },
        { id: 'r3', userId: 'u2', name: '李四', title: '舒适度报告_李四10.5', date: '2025-10-30 15:30', avatar: '/static/images/avatar.png', summary: '受试者李四在按摩第 5 分钟进入放松状态。', comfort: 85, hrv: 70, emgPeak: 125, age: 32, job: '工程师', duration: '25分钟' },
        { id: 'r4', userId: 'u3', name: '王五', title: '舒适度报告_王五10.5', date: '2025-11-02 15:30', avatar: '/static/images/avatar.png', summary: '王五反馈肩颈放松明显，未出现不适。', comfort: 79, hrv: 60, emgPeak: 115, age: 30, job: '教师', duration: '28分钟' },
        { id: 'r5', userId: 'u1', name: '张三', title: '舒适度报告_张三10.3', date: '2025-11-10 15:30', avatar: '/static/images/avatar.png', summary: '在第 8 分钟心率趋于平稳，舒适度保持高位。', comfort: 83, hrv: 66, emgPeak: 122, age: 28, job: '主管', duration: '30分钟' }
      ]
    },
    selectReport(item) {
      this.detailLoading = true
      this.loadReportDetail(item)
    },
    async loadReportDetail(item) {
      try {
        const res = await uniCloud.callFunction({
          name: 'history-report',
          data: {
            action: 'detail',
            reportId: item.id
          }
        })
        const detail = (res.result && res.result.data) || {}
        this.selectedReport = { ...item, ...detail }
      } catch (err) {
        console.warn('loadReportDetail failed, use list item', err)
        this.selectedReport = { ...item }
        if (!this.enableMockFallback) {
          uni.showToast({ title: '详情加载失败', icon: 'none' })
        }
      } finally {
        this.detailLoading = false
      }
    },
    onUserChange(e) {
      this.selectedUserIndex = Number(e.detail.value)
      this.fetchReports()
    },
    onStartDateChange(e) {
      const startDate = e.detail.value
      // 日期验证：开始日期不能晚于结束日期
      if (startDate > this.dateRange.end) {
        uni.showToast({ 
          title: '开始日期不能晚于结束日期', 
          icon: 'none',
          duration: 2000
        })
        return
      }
      // 日期范围验证：不能超过最大范围
      const startTime = new Date(startDate).getTime()
      const endTime = new Date(this.dateRange.end).getTime()
      const daysDiff = Math.ceil((endTime - startTime) / (1000 * 60 * 60 * 24))
      if (daysDiff > MAX_DATE_RANGE_DAYS) {
        uni.showToast({ 
          title: `日期范围不能超过${MAX_DATE_RANGE_DAYS}天`, 
          icon: 'none',
          duration: 2000
        })
        return
      }
      this.dateRange.start = startDate
      this.fetchReports()
    },
    onEndDateChange(e) {
      const endDate = e.detail.value
      // 日期验证：结束日期不能早于开始日期
      if (endDate < this.dateRange.start) {
        uni.showToast({ 
          title: '结束日期不能早于开始日期', 
          icon: 'none',
          duration: 2000
        })
        return
      }
      // 日期范围验证：不能超过最大范围
      const startTime = new Date(this.dateRange.start).getTime()
      const endTime = new Date(endDate).getTime()
      const daysDiff = Math.ceil((endTime - startTime) / (1000 * 60 * 60 * 24))
      if (daysDiff > MAX_DATE_RANGE_DAYS) {
        uni.showToast({ 
          title: `日期范围不能超过${MAX_DATE_RANGE_DAYS}天`, 
          icon: 'none',
          duration: 2000
        })
        return
      }
      this.dateRange.end = endDate
      this.fetchReports()
    },
    handleSearch() {
      if (this.searchTimer) clearTimeout(this.searchTimer)
      this.searchTimer = setTimeout(() => {
        this.fetchReports()
      }, SEARCH_DEBOUNCE_TIME)
    },
    handleReportClick(item) {
      const now = Date.now()
      if (this.lastClick.id === item.id && now - this.lastClick.time < DOUBLE_CLICK_TIME) {
        this.openHighRes()
      } else {
        this.selectReport(item)
      }
      this.lastClick = { id: item.id, time: now }
    },
    openHighRes() {
      if (!this.selectedReport) return
      uni.previewImage({
        urls: ['/static/login_backgroud.jpg'],
        current: 0
      })
    },
    handleExport() {
      if (!this.selectedReport) {
        uni.showToast({ title: '请先选择报告', icon: 'none' })
        return
      }
      uni.showLoading({ title: '导出中...' })
      uniCloud
        .callFunction({
          name: 'history-report',
          data: { action: 'export', reportId: this.selectedReport.id }
        })
        .then((res) => {
          uni.hideLoading()
          const url = res.result && res.result.url
          if (url) {
            // 触发下载或预览
            uni.downloadFile({
              url,
              success: () => {
                uni.showToast({ title: 'PDF 导出成功', icon: 'success' })
              },
              fail: () => {
                uni.showToast({ title: '下载失败', icon: 'none' })
              }
            })
          } else {
            uni.showToast({ title: '导出成功', icon: 'success' })
          }
        })
        .catch(() => {
          uni.hideLoading()
          uni.showToast({ title: '导出失败', icon: 'none' })
        })
    },
    handlePrint() {
      if (!this.selectedReport) {
        uni.showToast({ title: '请先选择报告', icon: 'none' })
        return
      }
      // this.showPrintModal = true
      uni.showToast({ title: '打印功能暂未实现', icon: 'none' })
    },
    handlePrintConfirm(printSettings) {
      console.log('打印设置确认:', printSettings)
      // 这里可以添加打印完成后的回调处理
    },
    handleAIService() {
      // this.showAIModal = true
      uni.showToast({ title: 'AI服务功能暂未实现', icon: 'none' })
    },
    handleFeedback() {
      uni.showModal({
        title: '问题反馈',
        content: this.selectedReport ? '已携带当前报告信息提交反馈。' : '请先选择报告，再提交反馈。',
        showCancel: false
      })
    },
    // 快速日期选择
    selectQuickDate(type) {
      const today = new Date()
      const start = new Date()
      today.setHours(23, 59, 59, 999)
      start.setHours(0, 0, 0, 0)
      
      switch(type) {
        case 'today':
          // 今天
          break
        case 'week':
          // 最近7天
          start.setDate(today.getDate() - 6)
          break
        case 'month':
          // 最近30天
          start.setDate(today.getDate() - 29)
          break
        case '3months':
          // 最近3个月
          start.setMonth(today.getMonth() - 3)
          break
      }
      
      this.dateRange.start = this.formatDate(start)
      this.dateRange.end = this.formatDate(today)
      this.fetchReports()
    },
    // 格式化日期
    formatDate(date) {
      const year = date.getFullYear()
      const month = String(date.getMonth() + 1).padStart(2, '0')
      const day = String(date.getDate()).padStart(2, '0')
      return `${year}-${month}-${day}`
    },
    // 排序功能
    onSortChange(e) {
      const index = Number(e.detail.value)
      const sortOption = this.sortOptions[index]
      this.sortBy = sortOption.key
      this.sortOrder = sortOption.order
      this.sortReports()
    },
    sortReports() {
      if (!this.visibleReports.length) return
      
      this.visibleReports.sort((a, b) => {
        let aVal, bVal
        
        switch(this.sortBy) {
          case 'date':
            aVal = new Date((a.date || '').replace(/-/g, '/')).getTime()
            bVal = new Date((b.date || '').replace(/-/g, '/')).getTime()
            break
          case 'comfort':
            aVal = a.comfort || 0
            bVal = b.comfort || 0
            break
          case 'name':
            aVal = (a.name || '').toLowerCase()
            bVal = (b.name || '').toLowerCase()
            break
          default:
            return 0
        }
        
        if (this.sortOrder === 'asc') {
          return aVal > bVal ? 1 : aVal < bVal ? -1 : 0
        } else {
          return aVal < bVal ? 1 : aVal > bVal ? -1 : 0
        }
      })
      
      // 如果当前选中的报告还在列表中，保持选中状态
      if (this.selectedReport) {
        const stillExists = this.visibleReports.find(r => r.id === this.selectedReport.id)
        if (!stillExists && this.visibleReports.length > 0) {
          this.selectReport(this.visibleReports[0])
        }
      }
    },
    // 图片处理
    getAvatarUrl(item) {
      // 如果图片加载失败，使用默认头像
      if (this.imageLoadErrors[item.id]) {
        return '/static/images/default-avatar.png'
      }
      return item.avatar || '/static/images/default-avatar.png'
    },
    handleImageError(reportId) {
      // 记录图片加载错误
      this.$set(this.imageLoadErrors, reportId, true)
    },
    // 统一错误处理
    handleError(error, defaultMessage = '操作失败') {
      console.error('Error:', error)
      const message = error?.message || error?.errMsg || defaultMessage
      uni.showToast({
        title: message,
        icon: 'none',
        duration: 2000
      })
    }
  }
}
</script>

<style scoped>
.page-content {
  padding: 40rpx 50rpx 40rpx 50rpx;
  box-sizing: border-box;
  color: #f7fbf8;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30rpx;
  flex-wrap: wrap;
  gap: 20rpx;
}

.page-title {
  font-size: 48rpx;
  font-weight: bold;
  color: #e5fff1;
  display: block;
}

.page-subtitle {
  font-size: 26rpx;
  color: rgba(255, 255, 255, 0.7);
  display: block;
  margin-top: 10rpx;
}

.header-actions {
  display: flex;
  gap: 16rpx;
  flex-wrap: wrap;
}

.action-btn {
  display: flex;
  align-items: center;
  gap: 8rpx;
  padding: 14rpx 24rpx;
  border-radius: 14rpx;
  background: rgba(14, 157, 96, 0.15);
  color: #f7fbf8;
  border: 1rpx solid rgba(255, 255, 255, 0.08);
}

.action-btn:active {
  background: rgba(14, 157, 96, 0.3);
}

.action-icon {
  font-size: 26rpx;
}

.content-grid {
  display: grid;
  grid-template-columns: 650rpx 1fr;
  gap: 30rpx;
  align-items: stretch;
}

.left-panel {
  display: flex;
  flex-direction: column;
  gap: 20rpx;
}

.filter-card,
.list-card,
.summary-card {
  background: rgba(18, 67, 53, 1);
  border-radius: 16rpx;
  padding: 20rpx;
  border: 1rpx solid rgba(255, 255, 255, 0.06);
  box-shadow: 0 6rpx 20rpx rgba(0, 0, 0, 0.2);
}

.filter-row {
  display: flex;
  gap: 16rpx;
  flex-wrap: wrap;
}

.date-row {
  display: flex;
  gap: 16rpx;
  margin-top: 16rpx;
  flex-wrap: wrap;
}

.quick-date-row {
  display: flex;
  align-items: center;
  gap: 16rpx;
  margin-top: 20rpx;
  flex-wrap: wrap;
}

.quick-date-label {
  font-size: 26rpx;
  color: rgba(255, 255, 255, 0.8);
  white-space: nowrap;
}

.quick-date-buttons {
  display: flex;
  gap: 12rpx;
  flex-wrap: wrap;
  flex: 1;
}

.quick-date-btn {
  padding: 8rpx 20rpx;
  background-color: rgba(255, 255, 255, 0.1);
  color: rgba(255, 255, 255, 0.9);
  border: 1rpx solid rgba(255, 255, 255, 0.2);
  border-radius: 8rpx;
  font-size: 24rpx;
  height: auto;
  line-height: 1.5;
}

.quick-date-btn::after {
  border: none;
}

.quick-date-btn:active {
  background-color: rgba(14, 157, 96, 0.3);
  border-color: #0e9d60;
}

.filter-item {
  flex: 1;
  min-width: 180rpx;
  display: flex;
  flex-direction: column;
  gap: 8rpx;
}

.search-item {
  flex: 1.2;
}

.filter-label {
  font-size: 24rpx;
  color: rgba(255, 255, 255, 0.8);
}

.picker-display {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12rpx 16rpx;
  background: rgba(255, 255, 255, 0.08);
  border-radius: 12rpx;
  font-size: 26rpx;
}

.picker-arrow {
  font-size: 22rpx;
  color: rgba(255, 255, 255, 0.7);
}

.search-box {
  display: flex;
  align-items: center;
  gap: 10rpx;
  background: rgba(255, 255, 255, 0.08);
  padding: 10rpx 14rpx;
  border-radius: 12rpx;
}

.search-icon {
  font-size: 26rpx;
  color: rgba(255, 255, 255, 0.8);
}

.search-input {
  flex: 1;
  color: #fff;
  font-size: 26rpx;
}

.list-card {
  min-height: 500rpx;
}

.list-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20rpx;
}

.list-title {
  font-size: 30rpx;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.9);
}

.sort-controls {
  display: flex;
  align-items: center;
}

.sort-btn {
  display: flex;
  align-items: center;
  gap: 8rpx;
  padding: 8rpx 16rpx;
  background-color: rgba(255, 255, 255, 0.1);
  border-radius: 8rpx;
  border: 1rpx solid rgba(255, 255, 255, 0.2);
}

.sort-icon {
  font-size: 24rpx;
}

.sort-text {
  font-size: 24rpx;
  color: rgba(255, 255, 255, 0.9);
}

.sort-btn:active {
  background-color: rgba(14, 157, 96, 0.3);
}

.report-list {
  max-height: 760rpx;
}

.report-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 16rpx;
  border-radius: 12rpx;
  margin-bottom: 12rpx;
  background: rgba(255, 255, 255, 0.04);
  border: 1rpx solid transparent;
  transition: all 0.2s ease;
}

.report-item:last-child {
  margin-bottom: 0;
}

.report-item.active {
  border-color: #34c759;
  background: rgba(52, 199, 89, 0.12);
}

.report-left {
  display: flex;
  align-items: center;
  gap: 12rpx;
}

.avatar {
  width: 48rpx;
  height: 48rpx;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.2);
}

.report-texts {
  display: flex;
  flex-direction: column;
  gap: 6rpx;
}

.report-title {
  font-size: 26rpx;
  color: rgba(255, 255, 255, 0.95);
}

.report-subtitle {
  font-size: 24rpx;
  color: rgba(255, 255, 255, 0.7);
}

.report-date {
  font-size: 24rpx;
  color: rgba(255, 255, 255, 0.6);
}

.right-panel {
  display: flex;
  flex-direction: column;
  gap: 30rpx;
  height: 100%;
}

.summary-card {
  min-height: calc(100vh - 200rpx);
  padding: 40rpx;
  display: flex;
  flex-direction: column;
  justify-content: flex-start;
  padding-top: 80rpx;
}

.chip-row {
  display: flex;
  gap: 20rpx;
  flex-wrap: wrap;
  margin-bottom: 50rpx;
}

.chip {
  padding: 16rpx 24rpx;
  border-radius: 12rpx;
  background: rgba(255, 255, 255, 0.08);
  color: rgba(255, 255, 255, 0.9);
  font-size: 32rpx;
}

.loading-text {
  color: rgba(255, 255, 255, 0.7);
  font-size: 36rpx;
  padding: 40rpx 20rpx;
  text-align: center;
}

.empty-text {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 80rpx 40rpx;
  text-align: center;
  min-height: 300rpx;
}

.empty-icon {
  font-size: 80rpx;
  margin-bottom: 20rpx;
  opacity: 0.5;
}

.empty-main-text {
  color: rgba(255, 255, 255, 0.9);
  font-size: 32rpx;
  font-weight: 500;
  margin-bottom: 12rpx;
  display: block;
}

.empty-hint-text {
  color: rgba(255, 255, 255, 0.6);
  font-size: 26rpx;
  display: block;
  line-height: 1.6;
}

.detail-loading {
  text-align: center;
}

.summary-body {
  display: flex;
  flex-direction: column;
  gap: 60rpx;
  flex: 1;
}

.summary-block {
  background: rgba(255, 255, 255, 0.04);
  padding: 40rpx 32rpx;
  border-radius: 16rpx;
}

.block-title {
  font-size: 40rpx;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.9);
}

.block-content {
  display: block;
  margin-top: 30rpx;
  color: rgba(255, 255, 255, 0.8);
  line-height: 1.8;
  font-size: 36rpx;
}

.info-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 40rpx;
}

.info-card {
  background: rgba(255, 255, 255, 0.04);
  border-radius: 16rpx;
  padding: 40rpx 32rpx;
  min-height: 360rpx;
}

.info-title {
  font-size: 36rpx;
  color: rgba(255, 255, 255, 0.9);
  margin-bottom: 30rpx;
  display: block;
}

.info-line {
  display: flex;
  gap: 12rpx;
  margin-bottom: 24rpx;
}

.info-label {
  color: rgba(255, 255, 255, 0.7);
  font-size: 32rpx;
}

.info-value {
  color: rgba(255, 255, 255, 0.95);
  font-size: 32rpx;
}

.comfort-card {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  justify-content: flex-start;
}

.comfort-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  width: 100%;
  margin-bottom: 30rpx;
}

.comfort-card .info-title {
  margin-bottom: 0;
  flex: 1;
}

.comfort-status-badge {
  display: flex;
  align-items: center;
  gap: 8rpx;
  padding: 8rpx 16rpx;
  border-radius: 20rpx;
  border: 1rpx solid;
  flex-shrink: 0;
}

.status-dot {
  width: 12rpx;
  height: 12rpx;
  border-radius: 50%;
  flex-shrink: 0;
}

.status-text {
  font-size: 24rpx;
  font-weight: 600;
}

.comfort-content {
  width: 100%;
  display: flex;
  flex-direction: column;
  gap: 30rpx;
}

.comfort-progress {
  width: 100%;
  display: flex;
  flex-direction: column;
  gap: 12rpx;
}

.progress-bar {
  width: 100%;
  height: 12rpx;
  background-color: rgba(255, 255, 255, 0.1);
  border-radius: 6rpx;
  overflow: hidden;
  position: relative;
}

.progress-fill {
  height: 100%;
  border-radius: 6rpx;
  transition: width 0.6s ease, background-color 0.3s ease;
  position: relative;
}

.progress-fill::after {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
  animation: shimmer 2s infinite;
}

@keyframes shimmer {
  0% {
    transform: translateX(-100%);
  }
  100% {
    transform: translateX(100%);
  }
}

.progress-labels {
  display: flex;
  justify-content: space-between;
  width: 100%;
}

.progress-label {
  font-size: 22rpx;
  color: rgba(255, 255, 255, 0.5);
  font-weight: 500;
}

.pie-wrapper {
  width: 300rpx;
  height: 300rpx;
  margin-top: 30rpx;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: visible;
  flex-shrink: 0;
}

.metric-row {
  display: flex;
  align-items: center;
  margin-top: 30rpx;
  flex-wrap: nowrap;
  gap: 20rpx;
}

.metric-value {
  font-size: 80rpx;
  font-weight: bold;
  color: rgba(255, 255, 255, 0.95);
  line-height: 1;
  transition: color 0.3s ease;
  letter-spacing: -2rpx;
}

.metric-unit {
  font-size: 36rpx;
  color: rgba(255, 255, 255, 0.6);
  margin-left: 12rpx;
  line-height: 1;
}


.preview-row {
  display: flex;
  justify-content: flex-end;
}

.primary-btn {
  background: #34c759;
  color: #0f2e1f;
  padding: 28rpx 48rpx;
  border-radius: 16rpx;
  font-size: 36rpx;
  border: none;
  font-weight: 600;
}

.primary-btn:active {
  background: #29a94a;
}

.primary-btn:disabled {
  opacity: 0.5;
}

@media (max-width: 1400px) {
  .content-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 768px) {
  .page-content {
    padding: 30rpx;
  }
  .header-actions {
    width: 100%;
  }
}
</style>