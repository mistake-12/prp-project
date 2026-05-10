<template>
  <view class="top-header" :style="headerStyle">
    <!-- 左侧区域（可放置其他内容，如logo或菜单按钮） -->
    <view class="left-area">
      <!-- 这里可以放置logo或其他内容 -->
	  <image class="logo" src="/static/top-headericon/logoweb.png"></image>
      <text class="app-title">荣泰医疗健康</text>
    </view>
    
    <!-- 右侧区域：下载、设置、用户信息 -->
    <view class="right-area">
      <!-- 下载图标 -->
      <view class="action-item" @click="handleDownload">
        <image class="icon-download" src="/static/top-headericon/download-02.png">️</image>
        <text class="action-text">下载</text>
      </view>
      
      <!-- 设置图标 -->
      <view class="action-item" @click="handleSettings">
        <image class="icon-settings" src="/static/top-headericon/settings.png"></image>
        <text class="action-text">设置</text>
      </view>
      
      <!-- 用户信息 -->
      <view class="user-info-container">
        <view class="user-info" @click="handleUserClick">
          <image class="user-avatar" :src="userInfo.avatar" mode="aspectFill" />
          <text class="user-name">{{ userInfo.name }}</text>
          <text class="dropdown-arrow">▼</text>
        </view>
        
        <!-- 用户菜单 -->
        <view class="user-menu" v-if="showUserMenu">
          <view class="menu-item" @click="handleProfile">
            <text class="menu-icon">👤</text>
            <text class="menu-text">个人资料</text>
          </view>
          <view class="menu-item" @click="handleHelp">
            <text class="menu-icon">❓</text>
            <text class="menu-text">帮助中心</text>
          </view>
          <view class="menu-divider"></view>
          <view class="menu-item logout" @click="handleLogout">
            <text class="menu-icon">🚪</text>
            <text class="menu-text">退出登录</text>
          </view>
        </view>
      </view>
    </view>
  </view>
</template>

<script>
export default {
  name: "TopHeader",
  data() {
    return {
      userInfo: {
        name: '用户昵称',
        avatar: '/static/images/avatar.png'
      },
      showUserMenu: false
    }
  },
  
  computed: {
    headerStyle() {
      return {
        height: '110rpx',
        zIndex: 1000
      }
    }
  },
  
  mounted() {
    this.loadUserInfo()
    
    // 点击页面其他区域关闭用户菜单
    document.addEventListener('click', this.handleDocumentClick)
  },
  
  beforeDestroy() {
    // 移除事件监听
    document.removeEventListener('click', this.handleDocumentClick)
  },
  
  methods: {
    loadUserInfo() {
      // 这里可以调用API获取用户信息
      const userData = uni.getStorageSync('userInfo')
      if (userData) {
        this.userInfo = userData
      }
    },
    
    // 处理用户信息点击
    handleUserClick() {
      this.showUserMenu = !this.showUserMenu
    },
    
    // 处理文档点击事件（关闭用户菜单）
    handleDocumentClick(e) {
      // 检查点击是否在用户信息区域外
      const userInfoContainer = this.$el?.querySelector('.user-info-container')
      if (userInfoContainer && !userInfoContainer.contains(e.target)) {
        this.showUserMenu = false
      }
    },
    
    // 处理下载
    handleDownload() {
      uni.showToast({
        title: '开始下载',
        icon: 'success'
      })
      
      // 模拟下载过程
      setTimeout(() => {
        uni.showModal({
          title: '下载完成',
          content: '文件已下载到本地',
          showCancel: false
        })
      }, 1500)
    },
    
    // 处理设置
    handleSettings() {
      uni.navigateTo({
        url: '/pages/settings/index'
      })
    },
    
    // 个人资料
    handleProfile() {
      this.showUserMenu = false
      uni.navigateTo({
        url: '/pages/user/profile'
      })
    },
    
    // 帮助中心
    handleHelp() {
      this.showUserMenu = false
      uni.navigateTo({
        url: '/pages/help/index'
      })
    },
    
    // 退出登录
    handleLogout() {
      this.showUserMenu = false
      uni.showModal({
        title: '确认退出',
        content: '您确定要退出登录吗？',
        success: (res) => {
          if (res.confirm) {
            this.performLogout()
          }
        }
      })
    },
    
    // 执行退出登录
    performLogout() {
      // 清除用户信息
      uni.removeStorageSync('userInfo')
      uni.removeStorageSync('token')
      
      // 跳转到登录页
      uni.reLaunch({
        url: '/pages/login/index'
      })
    }
  }
}
</script>

<style scoped>
.top-header {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  background: #0f8653;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0rpx 30rpx 0rpx 0rpx;
  box-shadow: 0 4rpx 20rpx rgba(0, 0, 0, 0.1);
  border-bottom: 1rpx solid rgba(255, 255, 255, 0.1);
}

/* 左侧区域 */
.left-area {
  display: flex;
  width: 196px;
  height: 110rpx;
  background-color: #0e9d60;
  align-items: center;
   border-right: 1rpx solid #0E9D60;
 
}

.logo{
	height: 70rpx;
	width: 70rpx;
	margin-left: 40rpx;
	margin-right: 5rpx;
	margin-top: 2rpx;
	
	margin-bottom: 2rpx;
}

.app-title {
  color: white;
  font-size: 28rpx;
  font-weight: normal;
  text-align: center;
}

/* 右侧区域 */
.right-area {
  display: flex;
  align-items: center;
  gap: 20rpx;
}

/* 操作图标 */
.action-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 10rpx 15rpx;
  border-radius: 20rpx;
  transition: all 0.3s ease;
  cursor: pointer;
}

.action-item:active {
  background: rgba(255, 255, 255, 0.1);
  transform: scale(0.9);
}

.icon-download{
	height: 32rpx;
	width: 32rpx;
	margin-bottom: 5rpx;
}
.icon-settings {
  height: 32rpx;
  width: 32rpx;
  margin-bottom: 5rpx;
}

.action-text {
  color: white;
  font-size: 20rpx;
  opacity: 0.9;
}

/* 用户信息区域 */
.user-info-container {
  position: relative;
}

.user-info {
  display: flex;
  align-items: center;
  padding: 10rpx 20rpx;
  border-radius: 50rpx;
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(10rpx);
  transition: all 0.3s ease;
  cursor: pointer;
}

.user-info:active {
  background: rgba(255, 255, 255, 0.2);
  transform: scale(0.95);
}

.user-avatar {
  width: 60rpx;
  height: 60rpx;
  border-radius: 50%;
  border: 2rpx solid rgba(255, 255, 255, 0.3);
  margin-right: 15rpx;
}

.user-name {
  color: white;
  font-size: 28rpx;
  font-weight: 500;
  max-width: 200rpx;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  margin-right: 10rpx;
}

.dropdown-arrow {
  color: white;
  font-size: 20rpx;
  opacity: 0.8;
  transition: transform 0.3s ease;
}

.user-info-container:active .dropdown-arrow {
  transform: rotate(180deg);
}

/* 用户菜单 */
.user-menu {
  position: absolute;
  top: 100%;
  right: 0;
  background: white;
  border-radius: 16rpx;
  box-shadow: 0 8rpx 40rpx rgba(0, 0, 0, 0.15);
  padding: 20rpx 0;
  min-width: 240rpx;
  z-index: 1001;
  margin-top: 10rpx;
  animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(-10rpx);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.menu-item {
  display: flex;
  align-items: center;
  padding: 20rpx 30rpx;
  transition: all 0.3s ease;
  cursor: pointer;
}

.menu-item:active {
  background: #f8f9fa;
}

.menu-item.logout {
  color: #e74c3c;
}

.menu-icon {
  font-size: 32rpx;
  margin-right: 20rpx;
  width: 40rpx;
  text-align: center;
}

.menu-text {
  font-size: 28rpx;
  color: #333;
}

.menu-item.logout .menu-text {
  color: #e74c3c;
}

.menu-divider {
  height: 1rpx;
  background: #e0e0e0;
  margin: 10rpx 0;
}

/* 响应式设计 */
@media (max-width: 768px) {
  .user-name {
    max-width: 120rpx;
  }
  
  .action-text {
    display: none; /* 在小屏幕上隐藏文字 */
  }
  
  .action-item {
    padding: 15rpx;
  }
  
  .right-area {
    gap: 15rpx;
  }
  
  .app-title {
    font-size: 28rpx;
  }
}
</style>