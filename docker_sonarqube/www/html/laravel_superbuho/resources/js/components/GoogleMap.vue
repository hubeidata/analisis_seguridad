<template>
  <div>
    <GmapMap style="width: 600px; height: 400px;" :zoom="12" :center="center"
        ref="map" @click="clicked">
      <GmapMarker v-if="start" :position="start.latLng" label="Domicilio"  />
    </GmapMap>
  </div>
</template>

<script>

export default {
  data () {
    return {
      start: null,
      center: { lat: 	41.40338, lng: -2.17403 },
      currentPlace: null
    }
  },
  mounted(){
    this.geolocate();
  },
  methods: {
    clicked (e) {
        console.log(e.Ta.x);
        console.log(e.Ta.y);
        console.log(e);
        this.start = {
          latLng: e.latLng
        }
    },
    setPlace(place) {
      this.currentPlace = place;
    },
    geolocate: function() {
        navigator.geolocation.getCurrentPosition(position => {
          this.center = {
            lat: position.coords.latitude,
            lng: position.coords.longitude
          };
        });
    },
  }
}
</script>


<style lang="scss" scoped></style>