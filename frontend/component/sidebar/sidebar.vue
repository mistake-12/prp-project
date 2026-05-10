

<template>
  <view class="global-sidebar" :style="sidebarStyle">
    <view 
      v-for="(item, index) in navItems" 
      :key="index"
      class="sidebar-item"
      :class="{ active: currentPath === item.url }"
      @click="navigateTo(item.url)"
    >
	  <view class="icon-left">
	          <image 
	            class="icon-img" 
	            :src="getIconPath(item.icon, currentPath === item.url)" 
	            mode="aspectFit"
	          ></image>
	        </view>
			
      <text class="sidebar-text">{{ item.text }}</text>
	  
	  <view class="icon-right">
	          <image 
	            class="arrow-img" 
	            :src="currentPath === item.url ? activeArrowIcon : normalArrowIcon" 
	            mode="aspectFit"
	          ></image>
	        </view>
			
      <view class="active-indicator" v-if="currentPath === item.url"></view>
    </view>
  </view>
</template>

<script>
export default {
  name: "GlobalSidebar",
  data() {
    return {
      currentPath: '',
	  topHeaderHeight: 110,
	  normalArrowIcon:'/static/sidebaricon/chevron-right.png',
	  activeArrowIcon:'/static/sidebaricon/chevron-right.png',
      navItems: [
        { text: '工作主页', icon:'main',url: '/pages/mainpage/mainhomepage' },
        { text: '详细分析', icon:'analyse',url: '/pages/analysepage/analysepage' },
        { text: '历史报告', icon:'history',url: '/pages/historicalreport/historicalreport' },
        { text: '用户管理', icon:'user',url: '/pages/uermanage/uermanage' }
      ]
    }
  },
  computed: {
      sidebarStyle() {
        return {
          top: this.topHeaderHeight + 'rpx', // 从顶部栏下方开始
          height: `calc(100vh - ${this.topHeaderHeight}rpx)` // 高度减去顶部栏
        }
      }
    },
  
  mounted() {
    this.updateCurrentPath()
  },
  
  methods: {
	   getIconPath(iconName, isActive = false) {
	        const state = isActive ? 'active' : 'normal'
	        return `/static/sidebaricon/${iconName}.png`
	      },
	  
    navigateTo(url) {
      // 防止重复跳转到当前页面
      if (this.currentPath === url) return
      
      this.currentPath = url
      
      // 使用页面跳转
      uni.navigateTo({
        url: url,
        success: () => {
          console.log('跳转成功:', url)
        },
        fail: (err) => {
          console.log('跳转失败:', err)
        }
      })
    },
    
    updateCurrentPath() {
      const pages = getCurrentPages()
      if (pages.length > 0) {
        const currentPage = pages[pages.length - 1]
        this.currentPath = '/' + currentPage.route
      }
    }
  }
}
</script>

<style scoped>
.global-sidebar {
  width: 196px;
  height: 100vh;
  background-color: #0f8653;
  position: fixed;
  left: 0;
  top: 0;
  z-index: 999;
  display: flex;
  flex-direction: column;
}

.sidebar-item {
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  border-bottom: 1rpx solid #0a643e;
  transition: all 0.3s ease;
  background-color: transparent;
}

.sidebar-item:last-child {
  border-bottom: none;
}

.sidebar-item.active {
  background-color: #0a643e;
}

.sidebar-item:active {
  opacity: 0.8;
}

.icon-left {
  width: 20px;
  height: 20px;
  margin-right: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.icon-img {
  width: 100%;
  height: 100%;
}

.sidebar-text {
  font-size: 28rpx;
  color: #ecf0f1;
  font-weight: 500;
}

.sidebar-item.active .sidebar-text {
  color: white;
  font-weight: 600;
}

.icon-right {
  width: 20px;
  height: 20px;
  margin-left: 35px;
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0.7;
  transition: all 0.3s ease;
}

.arrow-img {
  width: 100%;
  height: 100%;
}

.active-indicator {
  position: absolute;
  left: 0;
  top: 50%;
  transform: translateY(-50%);
  width: 6rpx;
  height: 60rpx;
  background-color: #e7e7e7;
  border-top-right-radius: 4rpx;
  border-bottom-right-radius: 4rpx;
}
@media (max-width: 768px) {
  .global-sidebar {
    width: 180rpx;
  }
  
  .sidebar-item {
    height: 100rpx;
  }
  
  .sidebar-text {
    font-size: 26rpx;
  }
}
</style>