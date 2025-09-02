<template>
  <v-container fluid class="detail-bg py-0">
    <v-row justify="center">
      <v-col cols="12" md="8">
        <v-card v-if="shoe" class="detail-card animated-fade">
          <v-img :src="shoe.image" height="500px" class="detail-img animated-zoom" />
          <v-card-title class="headline gold-text text-center">{{ shoe.name }}</v-card-title>
          <v-card-subtitle class="brand-text text-center">{{ shoe.brand }}</v-card-subtitle>
          <v-card-text>
            <div class="font-weight-bold text-success price-text text-center">฿{{ shoe.price }}</div>
            <div class="mt-2 text-center desc-text">{{ shoe.description }}</div>
            <v-row class="mt-4" justify="center">
              <v-col cols="12" sm="6" md="4">
                <v-chip color="warning" class="gold-chip" label><strong>Size:</strong> {{ shoe.size }}</v-chip>
              </v-col>
              <v-col cols="12" sm="6" md="4">
                <v-chip color="info" class="color-chip" label><strong>Color:</strong> {{ shoe.color }}</v-chip>
              </v-col>
            </v-row>
            <v-form ref="orderForm" class="mt-6 order-form">
              <v-select
                v-model="selectedSize"
                :items="shoe.size.split(',').map(s => s.trim())"
                label="เลือก Size"
                :rules="[v => !!v || 'กรุณาเลือก Size']"
                required
                class="form-input"
                outlined
                dense
              />
              <v-select
                v-model="selectedColor"
                :items="shoe.color.split(',').map(c => c.trim())"
                label="เลือก Color"
                :rules="[v => !!v || 'กรุณาเลือก Color']"
                required
                class="form-input"
                outlined
                dense
              />
              <v-text-field
                v-model="buyerName"
                label="ชื่อผู้ซื้อ"
                :rules="[v => !!v || 'กรุณากรอกชื่อ']"
                required
                class="form-input"
                outlined
                dense
                prepend-icon="mdi-account"
              />
              <v-text-field
                v-model="buyerAddress"
                label="ที่อยู่"
                :rules="[v => !!v || 'กรุณากรอกที่อยู่']"
                required
                class="form-input"
                outlined
                dense
                prepend-icon="mdi-home"
              />
              <v-text-field
                v-model="buyerPhone"
                label="เบอร์ติดต่อ"
                :rules="[v => !!v || 'กรุณากรอกเบอร์ติดต่อ', v => /^0[0-9]{8,9}$/.test(v) || 'เบอร์ไม่ถูกต้อง']"
                required
                class="form-input"
                outlined
                dense
                prepend-icon="mdi-phone"
              />
              <v-text-field
                v-model="buyerAmount"
                label="จำนวน"
                type="number"
                :rules="[v => !!v || 'กรุณากรอกจำนวน', v => v > 0 || 'จำนวนต้องมากกว่า 0']"
                required
                class="form-input"
                outlined
                dense
                prepend-icon="mdi-numeric"
              />
              <v-btn color="success" class="mt-4 order-btn" @click="submitOrder">สั่งซื้อ</v-btn>
              <div v-if="orderSuccess" class="text-success mt-2" style="display:none;">ส่งข้อมูลสั่งซื้อเรียบร้อย!</div>
              <div v-if="orderError" class="text-error mt-2">{{ orderError }}</div>
            </v-form>
          </v-card-text>
          <v-card-actions class="justify-center">
            <v-btn color="warning" class="gold-btn" to="/" depressed>กลับหน้าหลัก</v-btn>
          </v-card-actions>
        </v-card>
        <div v-else class="text-center py-10">
          <h2 class="gold-text">ไม่พบข้อมูลรองเท้า</h2>
          <v-btn color="warning" class="gold-btn" to="/" depressed>กลับหน้าหลัก</v-btn>
        </div>
      </v-col>
    </v-row>
  </v-container>
</template>

<script>
export default {
  data() {
    return {
      shoes: [
        {
          id: 1,
          name: 'Nike Air Max 270',
          brand: 'Nike',
          price: 4200,
          image: '/nike.png',
          description: 'รองเท้าวิ่งดีไซน์ล้ำ น้ำหนักเบา ใส่สบายทุกกิจกรรม',
          size: '38, 39, 40, 41, 42',
          color: 'ขาว, ดำ, เทา, น้ำเงิน'
        },
        {
          id: 2,
          name: 'Adizero Adios Pro Evo 2 Shoes',
          brand: 'Adidas',
          price: 20000,
          image: '/Adidas.png',
          description: 'รองเท้าวิ่งยอดนิยม ซัพพอร์ตดีเยี่ยม เหมาะกับทุกสภาพถนน',
          size: '39, 40, 41, 42, 43',
          color: 'ขาว, เขียว, ส้ม'
        },
        {
          id: 3,
          name: 'Converse Chuck Taylor',
          brand: 'Converse',
          price: 2500,
          image: '/converse.png',
          description: 'รองเท้าผ้าใบสุดคลาสสิค ใส่ได้ทุกโอกาส แมทช์ง่ายกับทุกชุด',
          size: '36, 37, 38, 39, 40, 41',
          color: 'ขาว, ดำ, แดง'
        },
        {
          id: 4,
          name: 'VANS CLASSIC SLIP_ON - HIBISCUS CHECK BLACK',
          brand: 'Vans',
          price: 1000.00 ,
          image: '/vans.jpg',
          description: 'รองเท้าสเก็ตบอร์ดสไตล์วินเทจ ใส่เท่ทุกสถานการณ์',
          size: '38, 39, 40, 41, 42, 43',
          color: 'ดำ, ขาว, ลายดอก'
        },
        {
          id: 5,
          name: 'Puma RS-X',
          brand: 'Puma',
          price: 1980.00,
          image: '/puma.png',
          description: 'รองเท้าสปอร์ตแฟชั่น ดีไซน์โดดเด่น ใส่สบาย',
          size: '39, 40, 41, 42',
          color: 'ขาว, ฟ้า, เขียว'
        },
        {
          id: 6,
          name: 'Reebok Classic',
          brand: 'Reebok',
          price: 9200.00,
          image: '/asics.png',
          description: 'รองเท้าสไตล์เรโทร ใส่ได้ทุกวัน แมทช์กับทุกลุค',
          size: '38, 39, 40, 41, 42, 43',
          color: 'ขาว, น้ำเงิน,เทา ,แดง'
        }
      ],
      selectedSize: '',
      selectedColor: '',
      buyerName: '',
      buyerAddress: '',
      buyerPhone: '',
      buyerAmount: 1,
      showSnackbar: false,
      orderSuccess: false,
      orderError: ''
    }
  },
  computed: {
    shoe() {
      const id = parseInt(this.$route.query.id)
      return this.shoes.find(s => s.id === id)
    }
  },
  methods: {
    async submitOrder() {
      this.orderSuccess = false;
      this.orderError = '';
      if (!this.selectedSize || !this.selectedColor || !this.buyerName || !this.buyerAddress || !this.buyerPhone || !this.buyerAmount) {
        this.orderError = 'กรุณากรอกข้อมูลให้ครบถ้วน';
        return;
      }
      try {
        const res = await fetch('/order.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            name: this.buyerName,
            address: this.buyerAddress,
            phone: this.buyerPhone,
            amount: this.buyerAmount,
            shoe: this.shoe.name,
            price: this.shoe.price,
            size: this.selectedSize,
            color: this.selectedColor
          })
        });
        if (res.ok) {
          this.orderSuccess = true;
          this.showSnackbar = true;
          this.selectedSize = '';
          this.selectedColor = '';
          this.buyerName = '';
          this.buyerAddress = '';
          this.buyerPhone = '';
          this.buyerAmount = 1;
        } else {
          this.orderError = 'เกิดข้อผิดพลาดในการส่งข้อมูล';
        }
      } catch (e) {
        this.orderError = 'ไม่สามารถเชื่อมต่อ API ได้';
      }
    }
  }
}
</script>

<style scoped>
.detail-bg {
  background: linear-gradient(135deg, #000000 0%, #e0e7ff 100%);
  min-height: 100vh;
}
.detail-card {
  border-radius: 24px;
  box-shadow: 0 8px 1000px rgba(0, 4, 250, 0.15);
  background: #5c5555;
  transition: box-shadow 0.3s, transform 0.3s;
}
.detail-card:hover {
  box-shadow: 0 16px 48px rgba(99,102,241,0.25);
  transform: translateY(-8px) scale(1.03);
}
.detail-img {
  border-radius: 24px 24px 0 0;
  box-shadow: 0 4px 24px rgba(0,0,0,0.12);
  transition: transform 0.5s;
}
.detail-img:hover {
  transform: scale(1.04);
}
.gold-text {
  color: #FFD700;
  text-shadow: 2px 2px 8px #333;
}
.brand-text {
  color: #6366f1;
  font-weight: 600;
}
.price-text {
  font-size: 1.5em;
  letter-spacing: 1px;
}
.desc-text {
  font-size: 1.1em;
  color: #111;
  margin-bottom: 12px;
}
.gold-chip {
  background: linear-gradient(90deg, #FFD700 0%, #f59e42 100%) !important;
  color: #fff !important;
  font-weight: bold;
  font-size: 1em;
}
.color-chip {
  background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%) !important;
  color: #fff !important;
  font-weight: bold;
  font-size: 1em;
}
.gold-btn {
  color: #fff !important;
  background: linear-gradient(90deg, #FFD700 0%, #f59e42 100%) !important;
  font-weight: bold;
  box-shadow: 0 2px 8px rgba(99,102,241,0.12);
  border-radius: 8px;
  transition: background 0.3s, box-shadow 0.3s;
}
.gold-btn:hover {
  background: linear-gradient(90deg, #f59e42 0%, #FFD700 100%) !important;
  box-shadow: 0 4px 16px rgba(99,102,241,0.18);
}
.animated-fade {
  animation: fadeIn 1.2s;
}
.animated-zoom {
  animation: zoomIn 1.2s;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes zoomIn {
  from { opacity: 0; transform: scale(0.9); }
  to { opacity: 1; transform: scale(1); }
}
* {
  color: #111 !important;
}
.order-form {
  background: #0e0a2e;
  border-radius: 18px;
  box-shadow: 0 2px 16px rgba(99,102,241,0.10);
  padding: 32px 24px;
  margin-top: 32px;
}
.form-input {
  margin-bottom: 18px;
  font-size: 1.1em;
}
.order-btn {
  font-size: 1.2em;
  font-weight: bold;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(99,102,241,0.12);
  transition: background 0.3s, box-shadow 0.3s;
}
.order-btn:hover {
  background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%) !important;
  color: #fff !important;
  box-shadow: 0 4px 16px rgba(99,102,241,0.18);
}
</style>
