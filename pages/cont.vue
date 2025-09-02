<template>
  <v-container fluid class="contact-bg py-0">
    <v-row justify="center" align="center">
      <v-col cols="12" md="6">
        <v-card class="contact-card animated-fade">
          <v-card-title class="headline text-center contact-title">ติดต่อผู้ดูแลระบบ (Admin)</v-card-title>
          <v-card-text>
            <v-form ref="contactForm" class="contact-form">
              <v-text-field
                v-model="name"
                label="ชื่อของคุณ"
                :rules="[v => !!v || 'กรุณากรอกชื่อ']"
                required
                outlined
                dense
                prepend-icon="mdi-account"
                class="form-input"
              />
              <v-text-field
                v-model="email"
                label="อีเมล"
                :rules="[v => !!v || 'กรุณากรอกอีเมล', v => /.+@.+\..+/.test(v) || 'รูปแบบอีเมลไม่ถูกต้อง']"
                required
                outlined
                dense
                prepend-icon="mdi-email"
                class="form-input"
              />
              <v-textarea
                v-model="message"
                label="ข้อความถึง Admin"
                :rules="[v => !!v || 'กรุณากรอกข้อความ']"
                required
                outlined
                rows="4"
                class="form-input"
                prepend-icon="mdi-message"
              />
              <v-btn color="primary" class="mt-4 contact-btn" @click="sendContact">ส่งข้อความ</v-btn>
              <v-snackbar v-model="showSnackbar" color="success" bottom left :timeout="3500">
                <span style="font-size:1.2em;font-weight:bold;">✅ ส่งข้อความสำเร็จ!</span>
              </v-snackbar>
              <div v-if="errorMsg" class="text-error mt-2">{{ errorMsg }}</div>
            </v-form>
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
      name: '',
      email: '',
      message: '',
      showSnackbar: false,
      errorMsg: ''
    }
  },
  methods: {
    sendContact() {
      this.errorMsg = '';
      if (!this.name || !this.email || !this.message) {
        this.errorMsg = 'กรุณากรอกข้อมูลให้ครบถ้วน';
        return;
      }
      if (!/.+@.+\..+/.test(this.email)) {
        this.errorMsg = 'รูปแบบอีเมลไม่ถูกต้อง';
        return;
      }
      // ตัวอย่าง: ส่งข้อมูลไป API หรือแสดง snackbar
      this.showSnackbar = true;
      this.name = '';
      this.email = '';
      this.message = '';
    }
  }
}
</script>

<style scoped>
.contact-bg {
  background: linear-gradient(135deg, #378fe7 0%, #e0e7ff 100%);
  min-height: 100vh;
}
.contact-card {
  border-radius: 24px;
  box-shadow: 0 8px 32px rgba(99,102,241,0.15);
  background: #000000;
  transition: box-shadow 0.3s, transform 0.3s;
}
.contact-card:hover {
  box-shadow: 0 16px 48px rgba(99,102,241,0.25);
  transform: translateY(-8px) scale(1.03);
}
.contact-title {
  color: #6366f1;
  font-weight: bold;
}
.contact-form {
  padding: 24px 12px 0 12px;
}
.form-input {
  margin-bottom: 18px;
  font-size: 1.1em;
}
.contact-btn {
  font-size: 1.1em;
  font-weight: bold;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(99,102,241,0.12);
  transition: background 0.3s, box-shadow 0.3s;
}
.contact-btn:hover {
  background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%) !important;
  color: #fff !important;
  box-shadow: 0 4px 16px rgba(99,102,241,0.18);
}
</style>
