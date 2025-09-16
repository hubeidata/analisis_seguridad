<template>
  <div>
    <button @click="generate">Generate and Bound to Lat Lngs</button>
    <GmapMap style="width: 600px; height: 400px;" :zoom="12" :center="center"
        ref="map" @click="clicked">
      <GmapMarker v-if="start" :position="start.latLng" label="S" />
      <GmapPolyline v-if="curvedPath" :path="curvedPath" />
    </GmapMap>
  </div>
</template>

<script>

export default {
  data () {
    return {
      markers: [],
      place: null,
      start: null,
      end: null,
      center: { lat: 45.508, lng: -73.587 },
      currentPlace: null
    }
  },
  watch: {
    markers(markers) {
      if (markers.length > 2) {
        const bounds = new google.maps.LatLngBounds()
        for (let m of markers) {
          bounds.extend(m.latLng)
        }
        this.$refs.map.fitBounds(bounds)
      }
    }
  },
  mounted(){
    this.geolocate();
  },
  methods: {
    clicked (e) {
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


    generate() {
      const spread = Math.random() + 0.001

      this.center = {
        lat: 1.38 + (Math.random() - 0.5) * spread,
        lng: 103.8 + (Math.random() - 0.5) * spread,
      }

      this.markers = _.range(30)
        .map(m => ({
          latLng: {
            lat: this.center.lat + (Math.random() - 0.5) * spread,
            lng: this.center.lng + (Math.random() - 0.5) * spread,
          }
        }))
    }
  }
}
</script>


<style lang="scss" scoped></style>