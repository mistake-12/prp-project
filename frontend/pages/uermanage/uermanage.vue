<template>
  <layout>
    <view class="page-content">
      <!-- 用户名片组件 -->
      <user-card :visible="showUserCard" :user-info="currentUser" @close="closeUserCard" @open-history="openUserHistory" />
    
      <text class="page-title">用户管理</text>
      <view class="content-card">
        <!-- 主要内容区域：左侧搜索和用户信息 + 右侧操作按钮 -->
        <view class="main-content-layout">
          <!-- 左侧区域：搜索和用户信息表单卡片 -->
          <view class="left-section">
            <!-- 搜索区域 -->
            <view class="search-section">
              <view class="search-box">
                <image class="search-icon" src="/static/search.png" mode="aspectFit"></image>
                <input class="search-input" type="text" placeholder="按姓名或用户ID搜索" v-model="searchKeyword" @input="handleSearch" />
              </view>
              <view class="filter-dropdowns">
                <view class="dropdown-container">
                  <view class="dropdown-header" @click="toggleDropdown('position')">
                    <text class="dropdown-text">{{ selectedPosition || '按职位筛选' }}</text>
                    <text class="dropdown-arrow">{{ showDropdowns.position ? '▲' : '▼' }}</text>
                  </view>
                  <view class="dropdown-menu" v-if="showDropdowns.position">
                    <view class="dropdown-item" v-for="position in positions" :key="position" @click="selectPosition(position)">
                      {{ position }}
                    </view>
                  </view>
                </view>
                
                <view class="dropdown-container">
                  <view class="dropdown-header" @click="toggleDropdown('status')">
                    <text class="dropdown-text">{{ selectedStatus || '按状态筛选' }}</text>
                    <text class="dropdown-arrow">{{ showDropdowns.status ? '▲' : '▼' }}</text>
                  </view>
                  <view class="dropdown-menu" v-if="showDropdowns.status">
                    <view class="dropdown-item" v-for="status in statuses" :key="status" @click="selectStatus(status)">
                      {{ status }}
                    </view>
                  </view>
                </view>
              </view>
            </view>
            
            <!-- 用户信息表格 -->
            <view class="user-table">
              <!-- 表头 -->
              <view class="table-header">
                <view class="table-column">用户ID</view>
                <view class="table-column">姓名</view>
                <view class="table-column">职位</view>
                <view class="table-column">状态</view>
                <view class="table-column">操作</view>
              </view>
              
              <!-- 表格内容 -->
              <view class="table-content">
                <view v-for="(user, index) in filteredUsers" :key="user.id" 
                      class="table-row" 
                      :class="index % 2 === 0 ? 'row-color-1' : 'row-color-2'">
                  <view class="table-column">{{ user.id }}</view>
                  <view class="table-column">{{ user.name }}</view>
                  <view class="table-column">{{ user.position }}</view>
                  <view class="table-column">
                    <view class="status-badge" :class="user.status.toLowerCase()">
                      {{ user.status }}
                    </view>
                  </view>
                  <view class="table-column">
                    <text class="action-link" @click="handleEdit(user)">编辑</text>
                    <text class="divider">|</text>
                    <text class="action-link" @click="handleView(user)">查看</text>
                  </view>
                </view>
              </view>
            </view>
          </view>
          
          <!-- 右侧区域：操作按钮 -->
          <view class="right-section">
            <view class="action-buttons-column">
              <button class="btn btn-add" @click="handleAddUser">
                <image class="btn-icon" src="/static/adduser.png" mode="aspectFit"></image>
                <text>添加用户</text>
              </button>
              <button class="btn btn-delete" @click="handleDeleteUser">
                <image class="btn-icon" src="/static/deleteuser.png" mode="aspectFit"></image>
                <text>删除用户</text>
              </button>
            </view>
          </view>
        </view>
      </view>
    </view>
  </layout>
</template>

<script>
import layout from '@/component/layout/layout.vue'
import userCard from '@/component/user-card/user-card.vue'

export default {
  components: {
    layout,
    userCard
  },
  data() {
    return {
      // 用户名片相关
      showUserCard: false,
      currentUser: null,
      
      // 搜索和筛选
      searchKeyword: '',
      selectedPosition: '',
      selectedStatus: '',
      showDropdowns: {
        position: false,
        status: false
      },
      
      // 下拉菜单选项
      positions: ['全部', '主管', '经理', '职员'],
      statuses: ['全部', '活跃', '不活跃'],
      
      // 用户列表数据
      users: [
        { id: '001', name: '张三', position: '主管', status: '活跃' },
        { id: '002', name: '李四', position: '经理', status: '不活跃' },
        { id: '003', name: '王五', position: '职员', status: '活跃' },
        { id: '004', name: '赵六', position: '职员', status: '活跃' },
        { id: '005', name: '钱七', position: '主管', status: '不活跃' }
      ]
    }
  },
  computed: {
    // 筛选后的用户列表
    filteredUsers() {
      return this.users.filter(user => {
        // 搜索筛选
        const matchesSearch = !this.searchKeyword || 
          user.id.includes(this.searchKeyword) || 
          user.name.includes(this.searchKeyword);
        
        // 职位筛选
        const matchesPosition = !this.selectedPosition || 
          this.selectedPosition === '全部' || 
          user.position === this.selectedPosition;
        
        // 状态筛选
        const matchesStatus = !this.selectedStatus || 
          this.selectedStatus === '全部' || 
          user.status === this.selectedStatus;
        
        return matchesSearch && matchesPosition && matchesStatus;
      });
    }
  },
  methods: {
    // 搜索处理
    handleSearch() {
      // 可以在这里添加搜索逻辑，比如防抖处理
    },
    
    // 切换下拉菜单显示
    toggleDropdown(type) {
      this.showDropdowns[type] = !this.showDropdowns[type];
      // 关闭其他下拉菜单
      if (type === 'position') {
        this.showDropdowns.status = false;
      } else {
        this.showDropdowns.position = false;
      }
    },
    
    // 选择职位
    selectPosition(position) {
      this.selectedPosition = position;
      this.showDropdowns.position = false;
    },
    
    // 选择状态
    selectStatus(status) {
      this.selectedStatus = status;
      this.showDropdowns.status = false;
    },
    
    // 添加用户
    handleAddUser() {
      uni.navigateTo({ url: '/pages/uermanage/adduser' });
    },
    
    // 删除用户
    handleDeleteUser() {
      uni.showModal({
        title: '确认删除',
        content: '您确定要删除选中的用户吗？',
        success: (res) => {
          if (res.confirm) {
            // 这里添加删除用户的逻辑
            uni.showToast({ title: '删除成功', icon: 'success' });
          }
        }
      });
    },
    
    // 编辑用户
    handleEdit(user) {
      uni.navigateTo({
        url: `/pages/uermanage/edituser?id=${user.id}`
      });
    },
    
    // 查看用户
    handleView(user) {
      // 模拟用户数据，实际应从API获取
      this.currentUser = {
        name: user.name,
        age: user.age || 28,
        email: user.email || '7820212329@qq.com',
        comfortScore: Math.floor(Math.random() * 100) + 1
      };
      this.showUserCard = true;
    },
    
    // 关闭用户名片
    closeUserCard() {
      this.showUserCard = false;
      this.currentUser = null;
    },
    
    // 打开用户历史记录
    openUserHistory() {
      uni.showToast({
        title: '打开历史记录功能开发中',
        icon: 'none'
      });
    }
  },
  // 点击外部关闭下拉菜单
    closeDropdowns(event) {
      if (!event.target.closest('.dropdown-container')) {
        this.showDropdowns.position = false;
        this.showDropdowns.status = false;
      }
    },
    
    mounted() {
      document.addEventListener('click', this.closeDropdowns);
    },
    
    beforeDestroy() {
      document.removeEventListener('click', this.closeDropdowns);
    }
};
</script>

<style scoped>
.page-content {
  padding: 50rpx;
}

.page-title {
  font-size: 48rpx;
  font-weight: bold;
  margin-bottom: 40rpx;
  margin-left: 80rpx;
  color: white;
  text-align: center;
}

.content-card {

  border-radius: 16rpx;
  margin-top: 50rpx;
  margin-left: 80rpx;
  box-shadow: 0 4rpx 20rpx rgba(0, 0, 0, 0.05);
  min-height: 100vh;
}

/* 主要内容布局 */
.main-content-layout {
  display: flex;
  gap: 50rpx;
  width: 100%;
}

/* 左侧区域 */
.left-section {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 20rpx;
  background-color: #124335;
  padding: 80rpx;
  border-radius: 16rpx;
}

/* 搜索区域 */
.search-section {
  display: flex;
  align-items: center;
  gap: 80rpx;
  margin-bottom: 20rpx;
  flex-wrap: wrap;
}

.search-box {
  display: flex;
  align-items: center;
  background-color: #1e5444;
  border-radius: 8rpx;
  padding: 0 20rpx;
  height: 80rpx;
  flex: 1;
  min-width: 300rpx;
}

.search-icon {
  width: 32rpx;
  height: 32rpx;
  margin-right: 20rpx;
  opacity: 0.6;
}

.search-input {
  flex: 1;
  height: 100%;
  font-size: 28rpx;
  color: #ffffff;
  background: transparent;
  border: none;
}

.search-input::placeholder {
  color: #ffffff;
  opacity: 1;
}

/* 浏览器兼容性前缀 */
.search-input::-webkit-input-placeholder {
  color: #ffffff;
  opacity: 1;
}

.search-input:-moz-placeholder {
  color: #ffffff;
  opacity: 1;
}

.search-input::-moz-placeholder {
  color: #ffffff;
  opacity: 1;
}

.search-input:-ms-input-placeholder {
  color: #ffffff;
  opacity: 1;
}

/* 筛选下拉菜单 */
.filter-dropdowns {
  display: flex;
  gap: 80rpx;
}

.dropdown-container {
  position: relative;
}

.dropdown-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  background-color: rgba(255, 255, 255, 0.8);
  border-radius: 8rpx;
  padding: 0 20rpx;
  height: 80rpx;
  min-width: 200rpx;
  cursor: pointer;
}

.dropdown-text {
  font-size: 28rpx;
  color: #333;
}

.dropdown-arrow {
  font-size: 24rpx;
  color: #666;
  margin-left: 10rpx;
}

.dropdown-menu {
  position: absolute;
  top: 100%;
  left: 0;
  right: 0;
  background-color: white;
  border-radius: 8rpx;
  box-shadow: 0 4rpx 20rpx rgba(0, 0, 0, 0.1);
  margin-top: 10rpx;
  z-index: 10;
  overflow: hidden;
}

.dropdown-item {
  padding: 20rpx;
  font-size: 28rpx;
  color: #333;
  cursor: pointer;
  transition: background-color 0.3s;
}

.dropdown-item:hover {
  background-color: #f5f5f5;
}

/* 右侧区域 */
.right-section {
  width: 250rpx;
  background-color: #002918;
  margin-left: 20rpx;
  border-radius: 12rpx;
  padding: 0rpx;
}

/* 操作按钮区域 - 垂直排列 */
.action-buttons-column {
  display: flex;
  flex-direction: column;
  gap: 50rpx;
}

.btn {
  width: 100%;
  padding: 15rpx 15rpx;
  border-radius: 16rpx;
  font-size: 28rpx;
  font-weight: 500;
  border: none;
  cursor: pointer;
  transition: all 0.3s;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 20rpx;
  background-color: #1e5444;
  color: white;
}

/* 按钮图标样式 */
.btn-icon {
  width: 32rpx;
  height: 32rpx;
}

.btn:active {
  background-color: #0a643e;
  transform: scale(0.98);
}

/* 用户信息表格 */
.user-table {
  width: 100%;
  border-radius: 12rpx;
  overflow: hidden;
}

/* 表格头部 */
.table-header {
  display: flex;
  background-color: #0e6b48;
  font-weight: 600;
  color: white;
}

/* 表格行 */
.table-row {
  display: flex;
  transition: all 0.3s;
}

.table-row:hover {
  background-color: rgba(255, 255, 255, 0.1);
}

/* 上下交错的行颜色 */
.row-color-1 {
  background-color: #1e5444;
}

.row-color-2 {
  background-color: #124335;
}

/* 表格列 */
.table-column {
  flex: 1;
  padding: 25rpx;
  font-size: 26rpx;
  color: white;
  text-align: center;
  border-bottom: 1rpx solid rgba(255, 255, 255, 0.1);
}

/* 表格列宽度调整 */
.table-column:nth-child(1) {
  flex: 0.5;
}

.table-column:nth-child(2) {
  flex: 0.8;
}

.table-column:nth-child(3) {
  flex: 1;
}

.table-column:nth-child(4) {
  flex: 0.8;
}

.table-column:nth-child(5) {
  flex: 1;
}

/* 状态标签 */
.status-badge {
  font-size: 26rpx;
  font-weight: 600;
  display: inline-block;
}

.status-badge.活跃 {
  color: #0E9D60;
}

.status-badge.不活跃 {
  color: #B9453F;
}

/* 操作链接 */
.action-link {
  color: #8bd3a9;
  cursor: pointer;
  margin: 0 10rpx;
  text-decoration: none;
  font-size: 26rpx;
}

.action-link:hover {
  text-decoration: underline;
  color: #5ec483;
}

.divider {
  color: rgba(255, 255, 255, 0.3);
}

/* 滚动条样式 */
::-webkit-scrollbar {
  width: 6rpx;
}

::-webkit-scrollbar-track {
  background-color: rgba(255, 255, 255, 0.1);
  border-radius: 3rpx;
}

::-webkit-scrollbar-thumb {
  background-color: rgba(255, 255, 255, 0.3);
  border-radius: 3rpx;
}

::-webkit-scrollbar-thumb:hover {
  background-color: rgba(255, 255, 255, 0.4);
}

/* 响应式设计 */
@media (max-width: 768px) {
  .search-filter-section {
    flex-direction: column;
    align-items: stretch;
  }
  
  .filter-dropdowns {
    justify-content: space-between;
  }
  
  .action-buttons {
    justify-content: center;
    flex-wrap: wrap;
  }
  
  .table-header,
  .table-row {
    font-size: 24rpx;
  }
  
  .table-column {
    padding: 20rpx 10rpx;
  }
}
</style>