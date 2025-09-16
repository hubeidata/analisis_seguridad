<template>
  <div>
    <div class="row">
      <div class="col-md-6 ml-auto mr-auto">
        <div class="profile-tabs" style="margin-top: 2.284rem">
          <ul
            class="nav nav-pills nav-pills-icons justify-content-center"
            role="tablist"
          >
            <li class="nav-item" v-if="opciones.O1">
              <a
                role="tab"
                data-toggle="tab"
                v-bind:class="isActive1"
                @click="mostrar(1)"
              >
                <i class="material-icons">location_city</i> Locales de Votación
              </a>
            </li>
            <li class="nav-item" v-if="opciones.O2">
              <a 
                role="tab"
                data-toggle="tab"
                v-bind:class="isActive2"
                @click="mostrar(2)"
              >
                <i class="material-icons">assignment</i> Mis reportes
              </a>
            </li>
            <li class="nav-item" v-if="opciones.O3">
              <a
                role="tab"
                data-toggle="tab"
                v-bind:class="isActive3"
                @click="mostrar(3)"
              >
                <i class="material-icons">holiday_village</i> Asignaciones
              </a>
            </li>
            <li class="nav-item"  v-if="opciones.O4">
              <a
                role="tab"
                data-toggle="tab"
                v-bind:class="isActive4"
                @click="mostrar(4)"
              >
                <i class="material-icons">leaderboard</i> Creación De Punto
                Critico
              </a>
            </li>
            <li class="nav-item"  v-if="opciones.O5">
              <a
                role="tab"
                data-toggle="tab"
                v-bind:class="isActive5"
                @click="mostrar(5)"
              >
                <i class="material-icons">library_books</i> Nota de Agente
              </a>
            </li>
            <li class="nav-item" v-if="opciones.O6">
              <a 
                role="tab"
                data-toggle="tab"
                v-bind:class="isActive6"
                @click="mostrar(6)"
              >
                <i class="material-icons">import_contacts</i> Historial de reportes
              </a>
            </li>
            <li class="nav-item" v-if="opciones.O7">
              <a 
                role="tab"
                data-toggle="tab"
                v-bind:class="isActive7"
                @click="mostrar(7)"
              >
                <i class="material-icons">import_contacts</i> Historial de N.A.
              </a>
            </li>
            <li class="nav-item">
              <a 
                role="tab"
                data-toggle="tab"
                v-bind:class="isActive8"
                @click="mostrar(8)"
              >
                <i class="material-icons">info_outline</i> Soporte Usuarios
              </a>
            </li>
            <li class="nav-item">
              <a 
                role="tab"
                data-toggle="tab"
                v-bind:class="isActive9"
                @click="mostrar(9)"
              >
                <i class="material-icons">info</i> Soporte Programación
              </a>
            </li>
            <li class="nav-item" v-if="opciones.O6">
              <a 
                role="tab"
                data-toggle="tab"
                v-bind:class="isActive10"
                @click="mostrar(10)"
              >
                <i class="material-icons">vpn_lock</i> Mapa de reportes
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <div class="tab-content tab-space">
      <router-view></router-view>
    </div>
  </div>
</template>

<script>
export default {
  name: 'nota_agente',
  props: ['modalidadservicio'],
  data() {
    return {
      opciones:{
        O1: false,
        O2: false,
        O3: false,
        O4: false,
        O5: false,
        O6: false,
        O7: false,
      },
      Inactive: "nav-link",
      Active: "nav-link active",
      isActive1: "nav-link",
      isActive2: "nav-link",
      isActive3: "nav-link",
      isActive4: "nav-link",
      isActive5: "nav-link",
      isActive6: "nav-link",
      isActive7: "nav-link",
      isActive8: "nav-link",
      isActive9: "nav-link",
      isActive10: "nav-link",
      asignar_colegios: false,
      enlace: "ofi_asignaciones",
      publicPath: document.getElementById("getAsset").href,
      configuracion: {
        headers: {
          "content-type": "multipart/form-data",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
            .content,
        },
      },
    };
  },
  mounted() {
    if(this.modalidadservicio == "jefe_operativo"){
  
      this.opciones.O1 = true;
      this.opciones.O2 = true;
      this.opciones.O6 = true;
      this.opciones.O7 = true;
          this.$swal({
              heightAuto: true,
              html:
                '<p>RECOMENDACIONES DURANTE LAS "ELECCIONES REGIONALES Y MUNICIPALES ERM-2022" REF. : DISPOSICION DE COMANDO N° 202200013589-COMASGEN-CO-PNP/OFIPOL El personal PNP pertenciente al SIPOL deberá respetar las garantías previstas en los artículos 342, 343, 344 y 345 de la Ley Organica de Elecciones, así como lo dispuesto  por el Tribunal Constitucional en su sentencia recaída en el Expediente N° 03087-2021-PHC/TC.</p>',
              showCloseButton: false,
              showCancelButton: false,
              focusConfirm: false,
            })
    }else if(this.modalidadservicio == "oficial_control"){
      this.opciones.O1 = true;
      this.opciones.O2 = true;
      this.opciones.O3 = true;
      this.opciones.O6 = true;
      this.opciones.O7 = true;
       this.$swal({
      heightAuto: true,
      html:
        '<p>RECOMENDACIONES DURANTE LAS "ELECCIONES REGIONALES Y MUNICIPALES ERM-2022" REF. : DISPOSICION DE COMANDO N° 202200013589-COMASGEN-CO-PNP/OFIPOL El personal PNP pertenciente al SIPOL deberá respetar las garantías previstas en los artículos 342, 343, 344 y 345 de la Ley Organica de Elecciones, así como lo dispuesto  por el Tribunal Constitucional en su sentencia recaída en el Expediente N° 03087-2021-PHC/TC.</p><iframe width="280" height="315" src="https://www.youtube.com/embed/P4744tFlNNA" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>',
      showCloseButton: false,
      showCancelButton: false,
      focusConfirm: false,
    })
    }else if(this.modalidadservicio == "agente"){
       this.$swal({
         heightAuto: true,
      html:
        '<p>RECOMENDACIONES DURANTE LAS "ELECCIONES REGIONALES Y MUNICIPALES ERM-2022" REF. : DISPOSICION DE COMANDO N° 202200013589-COMASGEN-CO-PNP/OFIPOL El personal PNP pertenciente al SIPOL deberá respetar las garantías previstas en los artículos 342, 343, 344 y 345 de la Ley Organica de Elecciones, así como lo dispuesto  por el Tribunal Constitucional en su sentencia recaída en el Expediente N° 03087-2021-PHC/TC.</p><iframe width="280" height="315" src="https://www.youtube.com/embed/HAWsjXWuJ88" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>',
      showCloseButton: false,
      showCancelButton: false,
      focusConfirm: false,
    })

      this.opciones.O1 = true;
      this.opciones.O2 = true;
      this.opciones.O5 = true;
         this.opciones.O7 = true;
    }else if(this.modalidadservicio == "agente_provincias"){
       this.$swal({
        heightAuto: true,
        html:
          '<p>RECOMENDACIONES DURANTE LAS "ELECCIONES REGIONALES Y MUNICIPALES ERM-2022" REF. : DISPOSICION DE COMANDO N° 202200013589-COMASGEN-CO-PNP/OFIPOL El personal PNP pertenciente al SIPOL deberá respetar las garantías previstas en los artículos 342, 343, 344 y 345 de la Ley Organica de Elecciones, así como lo dispuesto  por el Tribunal Constitucional en su sentencia recaída en el Expediente N° 03087-2021-PHC/TC.</p>',
        showCloseButton: false,
        showCancelButton: false,
        focusConfirm: false,
      })
      this.opciones.O1 = true;
      this.opciones.O2 = true;
      this.opciones.O5 = true;
      this.opciones.O6 = true;
      this.opciones.O7 = true;
    }
  },
  methods: {
    mostrar(event) {
      this.isActive1 = this.Inactive;
      this.isActive2 = this.Inactive;
      this.isActive3 = this.Inactive;
      this.isActive4 = this.Inactive;
      this.isActive5 = this.Inactive;
      this.isActive6 = this.Inactive;
      this.isActive7 = this.Inactive;
      this.isActive8 = this.Inactive;
      this.isActive9 = this.Inactive;
      if (event == 1) {
        if (this.$route.name != "lista_locales") {
          this.isActive1 = this.Active;
          this.$router.push({
            name: "lista_locales", params: { modalidadservicio: this.modalidadservicio }
          });
        }
      } else if (event == 2) {
        if (this.$route.name != "reportes") {
          this.isActive2 = this.Active;
          this.$router.push({
            name: "reportes", params: { modalidadservicio: this.modalidadservicio }
          });
        }
      } else if (event == 3) {
        if (this.$route.name != "asignaciones") {
          this.isActive3 = this.Active;
          this.$router.push({
            name: "asignaciones", params: { modalidadservicio: this.modalidadservicio }
          });
        }
      } else if (event == 4) {
        if (this.$route.name != "registrar_puntocritico") {
          this.isActive4 = this.Active;
          this.$router.push({
            name: "registrar_puntocritico", params: { modalidadservicio: this.modalidadservicio }
          });
        }
      } else if (event == 5) {
        if (this.$route.name != "nota_agente") {
          this.isActive5 = this.Active;
          this.$router.push({
            name: "nota_agente", params: { modalidadservicio: this.modalidadservicio }
          });
        }
      } else if (event == 6) {
        if (this.$route.name != "historial_reportes_jefes") {
          this.isActive6 = this.Active;
          this.$router.push({
            name: "historial_reportes_jefes", params: { modalidadservicio: this.modalidadservicio }
          });
        }
      } else if (event == 7) {
        if (this.$route.name != "historial_na_jefes") {
          this.isActive7 = this.Active;
          this.$router.push({
            name: "historial_na_jefes", params: { modalidadservicio: this.modalidadservicio }
          });
        }
      } else if (event == 8) {
         this.isActive8 = this.Active;
         this.$swal({
          title: '<strong>Implementación de sistemas</strong>',
          icon: 'info',
          html:
            '+51 966 826 505 <br><a class="nav-link" rel="tooltip" title="" data-placement="bottom" href="tel:51966826505" data-original-title="Llamar a la central" rel="nofollow"><i class="fa fa-phone"></i> Presiona aqui</a>',
          showCloseButton: false,
          showCancelButton: false,
          focusConfirm: false,
        })
      } else if (event == 9) {
        this.isActive9 = this.Active;
        this.$swal({
           width: 600,
           heightAuto: false,
          html:
            '<style>.swal2-html-container {height: 80vh;}</style><iframe allow="camera; microphone; fullscreen; display-capture; autoplay" src="https://meet.jit.si/SuperBuho_Iphone" style="height: 100%; width: 100%; border: 0px;"></iframe>',
          showCloseButton: false,
          showCancelButton: false,
          focusConfirm: false,
        })
      }else if (event == 10) {
        if (this.$route.name != "mapa_reportes") {
          this.isActive7 = this.Active;
          this.$router.push({
            name: "mapa_reportes", params: { modalidadservicio: this.modalidadservicio }
          });
        }
      }
    },
  },
};
</script>
