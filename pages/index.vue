<template>
  <v-container fluid class="main-bg py-0">
    <v-row justify="center" align="center">
      <v-col cols="12" md="8">
        <div class="header-gradient text-center mb-6 py-8">
          <logo />
          <h1 class="display-2 font-weight-bold mb-2 gold-text animated-fade">ร้านรองเท้า SneakerLand</h1>
          <p class="subtitle-1 animated-fade">ยินดีต้อนรับสู่ร้านขายรองเท้าแฟชั่นและสปอร์ตสุดฮิต! พบกับรองเท้าหลากหลายสไตล์ในราคาสุดพิเศษ</p>
        </div>
        <v-row>
          <v-col cols="12">
            <v-carousel hide-delimiter-background height="500" cycle interval="3000" class="carousel-shadow">
              <v-carousel-item v-for="shoe in shoes" :key="shoe.id">
                <div style="position:relative;cursor:pointer;" @click="$router.push(`/Suu_iD/ID_Suu1?id=${shoe.id}`)">
                  <v-img :src="shoe.image" height="500" contain class="carousel-img animated-zoom" />
                  <div style="position:absolute;bottom:24px;left:0;width:100%;color:#FFD700;padding:12px 0;font-size:2em;text-align:center;text-shadow:2px 2px 8px #333;">
                    {{ shoe.name }}
                  </div>
                </div>
                <div class="pa-4 text-center">
                  <div class="subtitle-1 mb-2 brand-text">{{ shoe.brand }}</div>
                  <div class="font-weight-bold text-success mb-2 price-text">฿{{ shoe.price }}</div>
                </div>
              </v-carousel-item>
            </v-carousel>
          </v-col>
        </v-row>
        <v-row class="mt-8">
          <v-col v-for="shoe in shoes" :key="shoe.id" cols="12" sm="6" md="4">
            <v-card class="shoe-card animated-fade" hover>
              <v-img :src="shoe.image" height="220px" class="card-img" />
              <v-card-title class="gold-text">{{ shoe.name }}</v-card-title>
              <v-card-subtitle class="brand-text">{{ shoe.brand }}</v-card-subtitle>
              <v-card-text>
                <div class="font-weight-bold text-success price-text">฿{{ shoe.price }}</div>
                <div>{{ shoe.description }}</div>
              </v-card-text>
              <v-card-actions>
                <v-btn
                  color="warning"
                  class="gold-btn"
                  :to="`/Suu_iD/ID_Suu1?id=${shoe.id}`"
                  depressed
                >ดูรายละเอียด</v-btn>
              </v-card-actions>
            </v-card>
          </v-col>
        </v-row>
      </v-col>
    </v-row>
  </v-container>
</template>

<script>
import Logo from '~/components/Logo.vue'

export default {
  components: {
    Logo
  },
  data() {
    return {
      shoes: [
        {
          id: 1,
          name: 'Nike Air Max 270',
          brand: 'Nike',
          price: 4200,
          image: 'nike.png',
          description: 'รองเท้าวิ่งดีไซน์ล้ำ น้ำหนักเบา ใส่สบายทุกกิจกรรม'
        },
        {
          id: 2,
          name: 'Adizero Adios Pro Evo 2 Shoes',
          brand: 'Adidas',
          price: 3900,
          image: 'Adidas.png',
          description: 'รองเท้าวิ่งยอดนิยม ซัพพอร์ตดีเยี่ยม เหมาะกับทุกสภาพถนน'
        },
        {
          id: 3,
          name: 'Converse Chuck Taylor',
          brand: 'Converse',
          price: 2500,
          image: 'converse.png',
          description: 'รองเท้าผ้าใบสุดคลาสสิค ใส่ได้ทุกโอกาส แมทช์ง่ายกับทุกชุด'
        },
        {
          id: 4,
          name: 'VANS CLASSIC SLIP_ON - HIBISCUS CHECK BLACK',
          brand: 'Vans',
          price: 1000.00 ,
          image: 'vans.jpg',
          description: 'รองเท้าสเก็ตบอร์ดสไตล์วินเทจ ใส่เท่ทุกสถานการณ์'
        },
        {
          id: 5,
          name: 'Puma RS-X',
          brand: 'Puma',
          price: 1980.00,
          image: 'puma.png',
          description: 'รองเท้าสปอร์ตแฟชั่น ดีไซน์โดดเด่น ใส่สบาย'
        },
        {
          id: 6,
          name: 'METASPEED SKY TOKYO',
          brand: 'asics',
          price: 9200.00,
          image: 'asics.png',
          description: 'รองเท้าสไตล์เรโทร ใส่ได้ทุกวัน แมทช์กับทุกลุค'
        }
      ]
    }
  }
}
</script>

<style scoped>
.main-bg {
  background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
  min-height: 100vh;
}
.header-gradient {
  background: linear-gradient(90deg, #1e293b 0%, #6366f1 100%);
  border-radius: 24px;
  box-shadow: 0 8px 32px rgba(99,102,241,0.15);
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
  font-size: 1.3em;
  letter-spacing: 1px;
}
.carousel-shadow {
  box-shadow: 0 8px 32px rgba(99,102,241,0.15);
  border-radius: 16px;
  margin-bottom: 32px;
}
.carousel-img {
  border-radius: 16px;
  box-shadow: 0 4px 24px rgba(0,0,0,0.12);
  transition: transform 0.5s;
}
.carousel-img:hover {
  transform: scale(1.04);
}
.shoe-card {
  border-radius: 18px;
  box-shadow: 0 4px 24px rgba(99,102,241,0.12);
  transition: box-shadow 0.3s, transform 0.3s;
  background: #fff;
}
.shoe-card:hover {
  box-shadow: 0 8px 32px rgba(99,102,241,0.25);
  transform: translateY(-8px) scale(1.03);
}
.card-img {
  border-radius: 18px 18px 0 0;
}
.gold-btn {
  color: #fff !important;
  background: linear-gradient(90deg, #000000 0%, #558bff 100%) !important;
  font-weight: bold;
  box-shadow: 0 2px 8px rgba(99,102,241,0.12);
  border-radius: 8px;
  transition: background 0.3s, box-shadow 0.3s;
}
.gold-btn:hover {
  background: linear-gradient(90deg, #f59e42 0%, #FFD700 100%) !important;
  box-shadow: 0 4px 16px #ffffff2e;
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
</style>
