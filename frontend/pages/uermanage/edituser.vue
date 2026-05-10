<template>
  <layout>
    <view class="page-content">
      <text class="page-title">编辑用户</text>
      <view class="content-card">
        <form class="user-form">
          <view class="form-item">
            <text class="form-label">用户ID</text>
            <input class="form-input" type="text" v-model="userForm.id" placeholder="请输入用户ID" disabled />
          </view>
          
          <view class="form-item">
            <text class="form-label">姓名</text>
            <input class="form-input" type="text" v-model="userForm.name" placeholder="请输入姓名" />
          </view>
          
          <view class="form-item">
            <text class="form-label">职位</text>
            <view class="form-select">
              <select class="select-input" v-model="userForm.position">
                <option value="">请选择职位</option>
                <option value="主管">主管</option>
                <option value="经理">经理</option>
                <option value="职员">职员</option>
              </select>
            </view>
          </view>
          
          <view class="form-item">
            <text class="form-label">状态</text>
            <view class="form-radio-group">
              <view class="radio-item">
                <radio value="活跃" v-model="userForm.status" />
                <text>活跃</text>
              </view>
              <view class="radio-item">
                <radio value="不活跃" v-model="userForm.status" />
                <text>不活跃</text>
              </view>
            </view>
          </view>
          
          <view class="form-item">
            <text class="form-label">邮箱</text>
            <input class="form-input" type="email" v-model="userForm.email" placeholder="请输入邮箱" />
          </view>
          
          <view class="form-item">
            <text class="form-label">电话</text>
            <input class="form-input" type="tel" v-model="userForm.phone" placeholder="请输入电话" />
          </view>
          
          <view class="form-buttons">
            <button class="btn btn-cancel" @click="handleCancel">取消</button>
            <button class="btn btn-save" @click="handleSave">保存</button>
          </view>
        </form>
      </view>
    </view>
  </layout>
</template>

<script>
import layout from '@/component/layout/layout.vue'

export default {
  components: {
    layout
  },
  data() {
    return {
      userForm: {
        id: '',
        name: '',
        position: '',
        status: '活跃',
        email: '',
        phone: ''
      }
    }
  },
  onLoad(options) {
    // 获取用户ID并加载用户信息
    const userId = options.id
    this.loadUserInfo(userId)
  },
  methods: {
    loadUserInfo(userId) {
      // 这里可以添加API调用逻辑，根据userId获取用户信息
      // 现在使用模拟数据
      const mockUsers = [
        { id: '001', name: '张三', position: '主管', status: '活跃', email: 'zhangsan@example.com', phone: '13800138000' },
        { id: '002', name: '李四', position: '经理', status: '不活跃', email: 'lisi@example.com', phone: '13900139000' },
        { id: '003', name: '王五', position: '职员', status: '活跃', email: 'wangwu@example.com', phone: '13700137000' },
        { id: '004', name: '赵六', position: '职员', status: '活跃', email: 'zhaoliu@example.com', phone: '13600136000' },
        { id: '005', name: '钱七', position: '主管', status: '不活跃', email: 'qianqi@example.com', phone: '13500135000' }
      ]
      
      const user = mockUsers.find(u => u.id === userId)
      if (user) {
        this.userForm = { ...user }
      } else {
        uni.showToast({
          title: '用户不存在',
          icon: 'none'
        })
        // 返回上一页
        setTimeout(() => {
          uni.navigateBack()
        }, 1500)
      }
    },
    
    handleSave() {
      // 表单验证
      if (!this.userForm.name || !this.userForm.position) {
        uni.showToast({
          title: '请填写必填信息',
          icon: 'none'
        })
        return
      }
      
      // 更新用户信息（这里可以添加API调用逻辑）
      uni.showToast({
        title: '更新成功',
        icon: 'success'
      })
      
      // 返回上一页
      setTimeout(() => {
        uni.navigateBack()
      }, 1500)
    },
    
    handleCancel() {
      // 返回上一页
      uni.navigateBack()
    }
  }
}
</script>

<style scoped>
.page-content {
  padding: 50rpx;
}

.page-title {
  font-size: 48rpx;
  font-weight: bold;
  margin-bottom: 40rpx;
  color: white;
  text-align: center;
}

.content-card {
  background-color: rgba(255, 255, 255, 0.4);
  border-radius: 16rpx;
  margin-top: 50rpx;
  padding: 60rpx;
  box-shadow: 0 4rpx 20rpx rgba(0, 0, 0, 0.05);
}

/* 表单样式 */
.user-form {
  max-width: 800rpx;
  margin: 0 auto;
}

.form-item {
  margin-bottom: 40rpx;
}

.form-label {
  display: block;
  font-size: 28rpx;
  color: white;
  margin-bottom: 15rpx;
  font-weight: 500;
}

.form-input {
  width: 100%;
  padding: 25rpx 30rpx;
  border-radius: 8rpx;
  font-size: 28rpx;
  background-color: rgba(255, 255, 255, 0.8);
  border: none;
  color: #333;
}

.form-input:disabled {
  background-color: rgba(255, 255, 255, 0.5);
  color: #999;
}

.form-select {
  width: 100%;
  padding: 25rpx 30rpx;
  border-radius: 8rpx;
  font-size: 28rpx;
  background-color: rgba(255, 255, 255, 0.8);
  border: none;
}

.select-input {
  width: 100%;
  background: transparent;
  border: none;
  color: #333;
  font-size: 28rpx;
}

.form-radio-group {
  display: flex;
  gap: 50rpx;
  align-items: center;
}

.radio-item {
  display: flex;
  align-items: center;
  gap: 10rpx;
  color: white;
  font-size: 28rpx;
}

/* 按钮样式 */
.form-buttons {
  display: flex;
  justify-content: center;
  gap: 50rpx;
  margin-top: 60rpx;
}

.btn {
  padding: 25rpx 80rpx;
  border-radius: 8rpx;
  font-size: 28rpx;
  font-weight: 500;
  border: none;
  cursor: pointer;
  transition: all 0.3s;
}

.btn-cancel {
  background-color: #95a5a6;
  color: white;
}

.btn-cancel:active {
  background-color: #7f8c8d;
  transform: scale(0.98);
}

.btn-save {
  background-color: #0f8653;
  color: white;
}

.btn-save:active {
  background-color: #0a643e;
  transform: scale(0.98);
}

/* 响应式设计 */
@media (max-width: 768px) {
  .content-card {
    padding: 40rpx;
  }
  
  .form-buttons {
    flex-direction: column;
  }
  
  .btn {
    width: 100%;
  }
}
</style>