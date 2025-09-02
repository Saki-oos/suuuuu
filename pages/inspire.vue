<template>
  <v-container fill-height class="login-bg py-0">
    <v-row align="center" justify="center">
      <v-col cols="12" sm="8" md="6">
        <v-card class="login-card animated-fade">
          <v-card-title class="headline justify-center login-title">เข้าสู่ระบบ/ลงทะเบียน</v-card-title>
          <v-card-text>
            <v-row justify="center" class="mb-6">
              <v-col cols="12" sm="6">
                <v-btn color="primary" block large class="login-btn" @click="loginType = 'member'">Login สมาชิก</v-btn>
              </v-col>
              <v-col cols="12" sm="6">
                <v-btn color="warning" block large class="login-btn" @click="loginType = 'admin'">Login Admin</v-btn>
              </v-col>
            </v-row>
            <v-form v-if="loginType === 'admin'" ref="adminForm" class="form-section">
              <v-text-field
                label="ตำแหน่ง"
                v-model="admin.position"
                :rules="[v => !!v || 'กรุณากรอกตำแหน่ง']"
                required
                outlined
                dense
                prepend-icon="mdi-briefcase"
              />
              <v-text-field
                label="เลขบัตรพนักงาน"
                v-model="admin.staffId"
                :rules="[v => !!v || 'กรุณากรอกเลขบัตรพนักงาน']"
                required
                outlined
                dense
                prepend-icon="mdi-card-account-details"
              />
              <v-text-field
                label="วันเกิด"
                v-model="admin.birthdate"
                :rules="[v => !!v || 'กรุณากรอกวันเกิด']"
                required
                outlined
                dense
                prepend-icon="mdi-cake"
                type="date"
              />
              <v-text-field
                label="ชื่อ"
                v-model="admin.name"
                :rules="[v => !!v || 'กรุณากรอกชื่อ']"
                required
                outlined
                dense
                prepend-icon="mdi-account"
              />
              <v-text-field
                label="อีเมล"
                v-model="admin.email"
                :rules="[v => !!v || 'กรุณากรอกอีเมล', v => /.+@.+\..+/.test(v) || 'รูปแบบอีเมลไม่ถูกต้อง']"
                required
                outlined
                dense
                prepend-icon="mdi-email"
              />
              <v-text-field
                label="รหัสผ่าน"
                v-model="admin.password"
                :append-icon="showAdminPassword ? 'mdi-eye' : 'mdi-eye-off'"
                :type="showAdminPassword ? 'text' : 'password'"
                @click:append="showAdminPassword = !showAdminPassword"
                :rules="[v => !!v || 'กรุณากรอกรหัสผ่าน', v => v.length >= 6 || 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร']"
                required
                outlined
                dense
                prepend-icon="mdi-lock"
              />
              <v-text-field
                label="ยืนยันรหัสผ่าน"
                v-model="admin.confirmPassword"
                :type="showAdminPassword ? 'text' : 'password'"
                :rules="[v => !!v || 'กรุณายืนยันรหัสผ่าน', v => v === admin.password || 'รหัสผ่านไม่ตรงกัน']"
                required
                outlined
                dense
                prepend-icon="mdi-lock"
              />
              <v-btn color="warning" block class="mt-4 login-btn" @click="registerAdmin">ลงทะเบียน Admin</v-btn>
              <v-snackbar v-model="showAdminSuccess" color="success" bottom left :timeout="3500">
                <span style="font-size:1.2em;font-weight:bold;">✅ ลงทะเบียน Admin สำเร็จ!</span>
              </v-snackbar>
              <div v-if="adminError" class="text-error mt-2">{{ adminError }}</div>
            </v-form>
            <v-form v-if="loginType === 'member'" ref="registerForm" class="form-section">
              <v-text-field
                label="ชื่อ"
                v-model="register.name"
                :rules="[v => !!v || 'กรุณากรอกชื่อ']"
                required
                outlined
                dense
                prepend-icon="mdi-account"
              />
              <v-text-field
                label="อีเมล"
                v-model="register.email"
                :rules="[v => !!v || 'กรุณากรอกอีเมล', v => /.+@.+\..+/.test(v) || 'รูปแบบอีเมลไม่ถูกต้อง']"
                required
                outlined
                dense
                prepend-icon="mdi-email"
              />
              <v-text-field
                label="รหัสผ่าน"
                v-model="register.password"
                :append-icon="showPassword ? 'mdi-eye' : 'mdi-eye-off'"
                :type="showPassword ? 'text' : 'password'"
                @click:append="showPassword = !showPassword"
                :rules="[v => !!v || 'กรุณากรอกรหัสผ่าน', v => v.length >= 6 || 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร']"
                required
                outlined
                dense
                prepend-icon="mdi-lock"
              />
              <v-text-field
                label="ยืนยันรหัสผ่าน"
                v-model="register.confirmPassword"
                :type="showPassword ? 'text' : 'password'"
                :rules="[v => !!v || 'กรุณายืนยันรหัสผ่าน', v => v === register.password || 'รหัสผ่านไม่ตรงกัน']"
                required
                outlined
                dense
                prepend-icon="mdi-lock"
              />
              <v-radio-group v-model="register.gender" label="เพศ" :rules="[v => !!v || 'กรุณาเลือกเพศ']">
                <v-radio label="ชาย" value="ชาย" />
                <v-radio label="หญิง" value="หญิง" />
                <v-radio label="อื่น ๆ" value="อื่น ๆ" />
              </v-radio-group>
              <v-select
                v-model="register.interests"
                :items="interestOptions"
                label="ความสนใจ"
                multiple
                chips
                :rules="[v => v.length > 0 || 'กรุณาเลือกความสนใจ']"
                required
                outlined
                dense
              />
              <v-btn color="primary" block class="mt-4 login-btn" @click="registerMember">ลงทะเบียน</v-btn>
              <v-snackbar v-model="showRegisterSuccess" color="success" bottom left :timeout="3500">
                <span style="font-size:1.2em;font-weight:bold;">✅ ลงทะเบียนสำเร็จ!</span>
              </v-snackbar>
              <div v-if="registerError" class="text-error mt-2">{{ registerError }}</div>
            </v-form>
            <v-snackbar v-model="showSnackbar" color="success" bottom left :timeout="3500">
              <span style="font-size:1.2em;font-weight:bold;">✅ เข้าสู่ระบบสำเร็จ!</span>
            </v-snackbar>
            <v-snackbar v-model="showRegisterSuccess" color="success" bottom left :timeout="3500">
              <span style="font-size:1.2em;font-weight:bold;">✅ ลงทะเบียนสำเร็จ!</span>
            </v-snackbar>
            <v-snackbar v-model="showAdminSuccess" color="success" bottom left :timeout="3500">
              <span style="font-size:1.2em;font-weight:bold;">✅ ลงทะเบียน Admin สำเร็จ!</span>
            </v-snackbar>
            <div v-if="errorMsg" class="text-error mt-2">{{ errorMsg }}</div>
            <div v-if="registerError" class="text-error mt-2">{{ registerError }}</div>
            <div v-if="adminError" class="text-error mt-2">{{ adminError }}</div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>

<script>
export default {
  data() {
    return {
      loginType: '',
      username: '',
      password: '',
      showSnackbar: false,
      errorMsg: '',
      showPassword: false,
      register: {
        name: '',
        email: '',
        password: '',
        confirmPassword: '',
        gender: '',
        interests: []
      },
      interestOptions: ['กีฬา', 'แฟชั่น', 'เทคโนโลยี', 'ท่องเที่ยว', 'ศิลปะ', 'อาหาร'],
      showRegisterSuccess: false,
      registerError: '',
      admin: {
        position: '',
        staffId: '',
        birthdate: '',
        name: '',
        email: '',
        password: '',
        confirmPassword: ''
      },
      showAdminPassword: false,
      showAdminSuccess: false,
      adminError: ''
    }
  },
  methods: {
    login() {
      this.errorMsg = '';
      if (!this.username || !this.password) {
        this.errorMsg = 'กรุณากรอกข้อมูลให้ครบถ้วน';
        return;
      }
      this.showSnackbar = true;
      this.username = '';
      this.password = '';
      this.loginType = '';
    },
    registerMember() {
      this.registerError = '';
      const valid = this.$refs.registerForm.validate();
      if (!valid) return;
      this.showRegisterSuccess = true;
      this.register = {
        name: '',
        email: '',
        password: '',
        confirmPassword: '',
        gender: '',
        interests: []
      };
      this.loginType = '';
    },
    registerAdmin() {
      this.adminError = '';
      const valid = this.$refs.adminForm.validate();
      if (!valid) return;
      this.showAdminSuccess = true;
      this.admin = {
        position: '',
        staffId: '',
        birthdate: '',
        name: '',
        email: '',
        password: '',
        confirmPassword: ''
      };
      this.loginType = '';
    }
  }
}
</script>

<style scoped>
.login-bg {
  background: linear-gradient(135deg, #f8fafc 0%, #becdff 100%);
  min-height: 100vh;
}
.login-card {
  border-radius: 24px;
  box-shadow: 0 8px 32px rgba(99,102,241,0.15);
  background: #fff;
  transition: box-shadow 0.3s, transform 0.3s;
}
.login-card:hover {
  box-shadow: 0 16px 48px rgba(99,102,241,0.25);
  transform: translateY(-8px) scale(1.03);
}
.login-title {
  color: #6366f1;
  font-weight: bold;
  text-align: center;
  letter-spacing: 1px;
}
.login-btn {
  font-size: 1.1em;
  font-weight: bold;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(99,102,241,0.12);
  transition: background 0.3s, box-shadow 0.3s;
}
.login-btn:hover {
  background: linear-gradient(90deg, #b2ff6a 0%, #60a5fa 100%) !important;
  color: #ff0000 !important;
  box-shadow: 0 4px 16px rgba(99,102,241,0.18);
}
.form-section {
  background: #000000;
  border-radius: 18px;
  box-shadow: 0 2px 16px rgba(99,102,241,0.10);
  padding: 32px 24px;
  margin-top: 24px;
}
.v-text-field, .v-select, .v-radio-group, .v-textarea {
  margin-bottom: 18px;
  font-size: 1.1em;
}
.v-btn {
  font-size: 1.1em;
  font-weight: bold;
  border-radius: 8px;
}
.animated-fade {
  animation: fadeIn 1.2s;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
