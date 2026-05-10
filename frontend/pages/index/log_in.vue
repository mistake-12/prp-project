<template>
  <view class="login-screen">
    <!-- 背景图片 -->
   
    
    <!-- 半透明遮罩层 -->
    <view class="overlay"></view>
    
    <!-- 左侧欢迎文本区域 -->
    <view class="welcome-section">
      <view class="welcome-title">welcome</view>
      <view class="system-title">Healthy system</view>
      <view class="welcome-subtitle">欢迎来到我们的健康系统</view>
    </view>
    
    <!-- 右侧登录表单区域 -->
    <view class="login-section">
      <view class="login-card">
        <view class="card-content">
          <view class="card-title">welcome</view>
          
          <view class="button-container">
            <view class="login-button" @click="handleLogin">
              <view class="button-bg"></view>
              <text class="button-text">登录</text>
            </view>
            
            <view class="register-button" @click="handleRegister">
              <view class="button-bg"></view>
              <text class="button-text">注册</text>
            </view>
          </view>
          
          <view class="terms-text">点击查看用户条款</view>
        </view>
      </view>
    </view>
  </view>
</template>

<script>
export default {
  data() {
    return {}
  },
  onLoad() {},
  methods: {
    handleLogin() {
      // 这里可以先做表单校验、调用登录接口等
      uni.showLoading({
        title: '登录中...'
      })

      // 模拟登录流程，预留真实API对接
      setTimeout(() => {
        uni.hideLoading()
        
        // 保存登录状态到本地存储
        uni.setStorageSync('isLoggedIn', true)
        uni.setStorageSync('loginTime', Date.now())
        
        // 可以保存用户信息（示例）
        uni.setStorageSync('userInfo', {
          name: '用户',
          avatar: ''
        })
        
        uni.showToast({
          title: '登录成功',
          icon: 'success',
          duration: 800
        })

        // 登录成功后跳转到主页
        // 使用 reLaunch 关闭所有页面，打开主页（防止返回登录页）
        setTimeout(() => {
          uni.reLaunch({
            url: '/pages/mainpage/mainhomepage',
            success: () => {
              console.log('跳转到主页成功')
            },
            fail: (err) => {
              console.error('跳转到主页失败:', err)
              uni.showToast({
                title: '跳转失败，请重试',
                icon: 'none'
              })
            }
          })
        }, 800)
      }, 800)
    },
    handleRegister() {
      uni.showToast({
        title: '注册功能',
        icon: 'none'
      })
      // 这里添加注册逻辑
    }
  }
}
</script>

<style>
/* 页面基础样式 */

page {
	  background-image: url('/static/login_backgroud.jpg');
	  background-size: cover;
	  background-repeat: no-repeat;
	  background-position: center;
	  background-attachment: fixed;
	  
	}

/* 主容器 */
.login-screen {
  position: relative;
  width: 100%;
  height: 100vh;
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

/* 背景图片 */
.background-image {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 1;
}

/* 半透明遮罩层 */
.overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 50%;
  height: 100%;
  background-color: rgba(63, 63, 63, 0.5);
  z-index: 2;
}

/* 左侧欢迎区域 */
.welcome-section {
  position: relative;
  z-index: 3;
  padding: 60rpx 40rpx;
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.welcome-title {
  color: #ffffff;
  font-family: "Inter-Regular", Helvetica;
  font-size: 64rpx;
  font-weight: 400;
  margin-bottom: 20rpx;
}

.system-title {
  color: #ffffff;
  font-family: "Inter-Regular", Helvetica;
  font-size: 96rpx;
  font-weight: 400;
  line-height: 1.2;
  margin-bottom: 40rpx;
  max-width: 100%;
}

.welcome-subtitle {
  color: #ffffff;
  font-family: "Inter-Regular", Helvetica;
  font-size: 36rpx;
  font-weight: 400;
}

/* 右侧登录区域 */
.login-section {
  position: relative;
  z-index: 3;
  padding: 40rpx;
  display: flex;
  justify-content: center;
  align-items: center;
}

.login-card {
  background-color: rgba(217, 217, 217, 0.75);
  border-radius: 39rpx;
  width: 100%;
  max-width: 600rpx;
  padding: 60rpx 40rpx;
}

.card-content {
  display: flex;
  flex-direction: column;
  align-items: center;
}

.card-title {
  color: #000000;
  font-family: "Inter-Regular", Helvetica;
  font-size: 48rpx;
  font-weight: 400;
  margin-bottom: 80rpx;
}

.button-container {
  width: 100%;
  display: flex;
  flex-direction: column;
  gap: 60rpx;
  margin-bottom: 80rpx;
}

/* 按钮样式 */
.login-button,
.register-button {
  position: relative;
  height: 100rpx;
  width: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
}

.button-bg {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: #537e5c;
  border-radius: 20rpx;
}

.button-text {
  color: #ffffff;
  font-family: "Inter-Regular", Helvetica;
  font-size: 36rpx;
  font-weight: 400;
  position: relative;
  z-index: 1;
}

.terms-text {
  color: #7e7c7c;
  font-family: "Inter-Regular", Helvetica;
  font-size: 28rpx;
  font-weight: 400;
  text-align: center;
}

/* 平板和桌面端布局 */
@media (min-width: 768px) {
  .login-screen {
    flex-direction: row;
  }
  
  .welcome-section {
    flex: 1;
    padding: 80rpx 60rpx;
  }
  
  .welcome-title {
    font-size: 80rpx;
  }
  
  .system-title {
    font-size: 120rpx;
  }
  
  .welcome-subtitle {
    font-size: 40rpx;
  }
  
  .login-section {
    flex: 0 0 50%;
    max-width: 50%;
    padding: 80rpx 40rpx;
  }
  
  .login-card {
    max-width: 500rpx;
    padding: 80rpx 50rpx;
  }
  
  .card-title {
    font-size: 52rpx;
  }
  
  .button-text {
    font-size: 38rpx;
  }
  
  .terms-text {
    font-size: 30rpx;
  }
}

/* 大屏幕桌面布局 */
@media (min-width: 1200px) {
  .welcome-section {
    padding: 100rpx 80rpx;
  }
  
  .welcome-title {
    font-size: 96rpx;
  }
  
  .system-title {
    font-size: 144rpx;
  }
  
  .welcome-subtitle {
    font-size: 48rpx;
  }
  
  .login-section {
    padding: 100rpx 60rpx;
  }
  
  .login-card {
    max-width: 600rpx;
    padding: 100rpx 60rpx;
  }
  
  .card-title {
    font-size: 60rpx;
  }
  
  .button-text {
    font-size: 42rpx;
  }
  
  .terms-text {
    font-size: 32rpx;
  }
}

/* 小屏幕手机适配 */
@media (max-width: 360px) {
  .welcome-section {
    padding: 40rpx 30rpx;
  }
  
  .welcome-title {
    font-size: 52rpx;
  }
  
  .system-title {
    font-size: 72rpx;
  }
  
  .welcome-subtitle {
    font-size: 30rpx;
  }
  
  .login-section {
    padding: 30rpx;
  }
  
  .login-card {
    padding: 50rpx 30rpx;
  }
  
  .card-title {
    font-size: 42rpx;
    margin-bottom: 60rpx;
  }
  
  .button-container {
    gap: 40rpx;
    margin-bottom: 60rpx;
  }
  
  .login-button,
  .register-button {
    height: 90rpx;
  }
  
  .button-text {
    font-size: 32rpx;
  }
  
  .terms-text {
    font-size: 26rpx;
  }
}

/* 横屏模式适配 */
@media (orientation: landscape) and (max-height: 500px) {
  .login-screen {
    flex-direction: row;
    height: auto;
    min-height: 100vh;
  }
  
  .welcome-section {
    flex: 1;
    padding: 40rpx;
  }
  
  .login-section {
    flex: 0 0 45%;
    max-width: 45%;
    padding: 40rpx;
  }
  
  .welcome-title {
    font-size: 48rpx;
  }
  
  .system-title {
    font-size: 64rpx;
  }
  
  .welcome-subtitle {
    font-size: 28rpx;
  }
  
  .login-card {
    padding: 40rpx 30rpx;
  }
  
  .card-title {
    font-size: 40rpx;
    margin-bottom: 40rpx;
  }
  
  .button-container {
    gap: 30rpx;
    margin-bottom: 40rpx;
  }
  
  .login-button,
  .register-button {
    height: 80rpx;
  }
  
  .button-text {
    font-size: 30rpx;
  }
  
  .terms-text {
    font-size: 24rpx;
  }
}

/* 超小屏幕适配 */
@media (max-width: 320px) {
  .welcome-section {
    padding: 30rpx 20rpx;
  }
  
  .welcome-title {
    font-size: 44rpx;
  }
  
  .system-title {
    font-size: 60rpx;
  }
  
  .welcome-subtitle {
    font-size: 26rpx;
  }
  
  .login-section {
    padding: 20rpx;
  }
  
  .login-card {
    padding: 40rpx 25rpx;
  }
  
  .card-title {
    font-size: 38rpx;
    margin-bottom: 50rpx;
  }
  
  .button-container {
    gap: 30rpx;
    margin-bottom: 50rpx;
  }
  
  .login-button,
  .register-button {
    height: 80rpx;
  }
  
  .button-text {
    font-size: 30rpx;
  }
  
  .terms-text {
    font-size: 24rpx;
  }
}
</style>