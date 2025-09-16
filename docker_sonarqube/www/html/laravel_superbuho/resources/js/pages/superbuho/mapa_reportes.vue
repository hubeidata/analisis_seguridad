<template>
<div>
<div class="form-group bmd-form-group">
      <div class="row">
        <div class="col-md-6">
            <div class="form-group bmd-form-group">
            <label>Fecha y hora (desde)</label>

                <input type="datetime-local" class="form-control" v-model="fechaini">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group bmd-form-group">
            <label>Fecha y hora (hasta)</label>

                <input type="datetime-local" class="form-control" v-model="fechaend">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group bmd-form-group">
              <button type="button" v-on:click="getresumenes" class="btn btn-rose btn-upgrade btn-lg">
                <i class="material-icons">done_outline</i> Buscar
              </button>
              </div>
        </div>
      </div>
  </div>
  <p v-text="situacion"></p>
   <l-map style="height: 700px; width: auto !important;" :zoom="zoom" :center="center">
      <l-tile-layer :url="url" :attribution="attribution"></l-tile-layer>
    <!--   <l-marker :lat-lng="marker">
          <l-icon
            :icon-anchor="staticAnchor"
            class-name="someExtraClass"
          >
            <div class="headline">
              {{ customText }}
            </div>
            <img src="https://dirin.policia.gob.pe:8081/serpol/images/policia/green-marker.png">
          </l-icon>
            <l-popup content="Circle" />
      </l-marker> -->

      <l-marker v-for="item in markers" :key="item.id" :lat-lng="item.latlng">
          <l-icon
            :icon-anchor="staticAnchor"
            class-name="someExtraClass"
          >
           <!--  <div class="headline">
              {{ customText }}
            </div> -->
            <img src="https://dirin.policia.gob.pe:8081/serpol/images/policia/green-marker.png">
          </l-icon>
            <l-popup :content="item.content" />
      </l-marker>
      <!--
        <v-marker v-for="item in markers" :key="item.id" :lat-lng="item.latlng" @l-add="$event.target.openPopup()"> 
          <v-popup :content="item.content"></v-popup>
      </v-marker> 
        -->
  </l-map>
</div>

</template>
<script>
import "leaflet/dist/leaflet.css";
import { LMap, LTileLayer, LMarker, LPopup, LIcon } from "vue2-leaflet";
import { latLng, icon } from "leaflet";
import {functions} from "../../functions.js";
export default {
    name : 'mapa_reportes',
     components: {
        LMap,
        LTileLayer,
        LMarker,
        LPopup,
        LIcon
    },
    data () {
      return{
        fechaini: '',
        fechaend: '',
        cargando: false,
        situacion: '0 puntos',
        publicPath: document.getElementById("getAsset").href,
        configuracion: {
            headers: {
                'content-type': 'multipart/form-data',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        },
        links: {
            resumenes: 'historial_reportes_mapa',
        },
        url: "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
        attribution:
          '&copy; <a target="_blank" href="http://osm.org/copyright">OpenStreetMap</a> contributors',
        zoom: 13,
        center: [-12.1143296, -77.0048],
        marker: [47.417220, -1.222482],
        markers: [],
        icon: icon({
          iconUrl: "https://dirin.policia.gob.pe:8081/serpol/images/policia/green-marker.png",
          iconSize: [32, 37],
          iconAnchor: [16, 37]
        }),
        staticAnchor: [16, 37],
        customText: "Foobar",
        iconSize: 64
      }
    },
    computed: {
      dynamicSize() {
        return [this.iconSize, this.iconSize * 1.15];
      },
      dynamicAnchor() {
        return [this.iconSize / 2, this.iconSize * 1.15];
      }
    },
    mounted(){
      // this.getresumenes();
      // window.setTimeout( () => {
      //   this.markers.push({
      //     id: 1,
      //     latlng: L.latLng(47.417220, -1.222482),
      //     content: 'Hi! this is my popup data'
      //   });
      // }, 1000);
      //  window.setTimeout( () => {
      //   this.markers.push({
      //     id: 2,
      //     latlng: L.latLng(47.417220, -1.25),
      //     content: 'Another'
      //   });
      // }, 2000);
    },
    methods:{
      getresumenes(){
        this.cargando = true;
        this.situacion = "Buscando coordenadas";
        this.markers = [];
        let formData = new FormData();
        formData.append('fechaini', this.fechaini);
        formData.append('fechaend', this.fechaend);
        axios.post(this.publicPath+this.links.resumenes,formData,this.configuracion)
          .then(response => {
            this.cargando = false;
            this.situacion = "Busqueda completa...";
            window.setTimeout( () => {
               this.situacion = `${reportes.length} reportes encontrados`;
            }, 2000);
            let reportes = response.data.data;
            reportes.forEach(e => {
               this.pushearmapa(e)
            });
          }).catch(err => {    
				      functions.alertas_error(err);
          });
      },
      pushearmapa(cont){
        if( cont.latitud == null || cont.latitud == ''){

        }else{
          console.log(cont)
          this.markers.push({
            id: cont.id,
            latlng: L.latLng(cont.latitud, cont.longitud),
            content: `
            <p>Colegio: ${cont.local}</p>
            <p>Resumen: ${cont.resumen}</p>
            <p>Agente: ${cont.usuario}</p>
            <p>Fecha: ${cont.fechahoraregistro}</p>`
          });
        }
        
      }
    }
}
</script>

<style scoped>

</style>