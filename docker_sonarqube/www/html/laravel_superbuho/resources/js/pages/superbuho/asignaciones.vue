<template>
  <div class="container">
    <div class="section section-contacts">
      <div class="row">
        <div class="row" v-show="cargando">
          <div class="col-md-4"></div>
          <div class="col-md-4">
            <img
              :src="`${publicPath}assets/img/cargando_oso.gif`"
              class="img-raised rounded-circle img-fluid"
            />
          </div>
          <div class="col-md-4"></div>
        </div>
        <div class="col-md-8 ml-auto mr-auto" v-show="cargando == false">
          <h2 class="text-center title">Asignar local de votación</h2>
          <form class="contact-form">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group bmd-form-group">
                  *&nbsp;&nbsp;
                  <label class="bmd-label-floating">Ingrese el cip</label>
                  <input
                    type="number"
                    class="form-control"
                    v-model="registronuevo.cip"
                  />
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group bmd-form-group">
                  *&nbsp;&nbsp;
                  <label class="bmd-label-floating">Seleccione el Local</label>
                  <v-select
                    v-model="registronuevo.local"
                    :options="locales"
                    :reduce="(locales) => locales.contexto"
                    label="local"
                    class="form-control"
                  ></v-select>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4 ml-auto mr-auto text-center">
                <button
                  type="button"
                  v-on:click="asignar"
                  class="btn btn-rose btn-upgrade btn-lg"
                >
                  <i class="material-icons">done_outline</i> Asignar
                </button>
              </div>
            </div>
          </form>

          <h2 class="text-center title" v-show="mosttrarregistrando">
            Resultado de la asignacion
          </h2>
          <form class="contact-form" v-show="mosttrarregistrando">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group bmd-form-group">
                  *&nbsp;&nbsp;
                  <label class="bmd-label-floating"
                    >Ya tiene asignado ese local</label
                  >
                  <input
                    type="text"
                    class="form-control"
                    v-model="dataasignada.yatieneestelocal"
                  />
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group bmd-form-group">
                  *&nbsp;&nbsp;
                  <label class="bmd-label-floating">Nombre del efectivo</label>
                  <input
                    type="text"
                    class="form-control"
                    v-model="dataobtenida.nombre"
                  />
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group bmd-form-group">
                  *&nbsp;&nbsp;
                  <label class="bmd-label-floating">¿ Tiene usuario ?</label>
                  <input
                    type="text"
                    class="form-control"
                    v-model="dataasignada.tieneusuario"
                  />
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group bmd-form-group">
                  *&nbsp;&nbsp;
                  <label class="bmd-label-floating">Estado de usuario</label>
                  <input
                    type="text"
                    class="form-control"
                    v-model="dataasignada.usuarioactivo"
                  />
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group bmd-form-group">
                  *&nbsp;&nbsp;
                  <label class="bmd-label-floating"
                    >¿ Fue asignado correctamente ?</label
                  >
                  <input
                    type="text"
                    class="form-control"
                    v-model="dataasignada.registrado"
                  />
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import "vue-select/dist/vue-select.css";
import {functions} from "../../functions.js";
export default {
  name: "asignaciones",
  data() {
    return {
      cargando: false,
      publicPath: document.getElementById("getAsset").href,
      configuracion: {
        headers: {
          "content-type": "multipart/form-data",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
            .content,
        },
      },
      registronuevo: {
        cip: null,
        local: null,
      },
      dataasignada: {
        registrado: "NO",
        tieneusuario: "NO",
        usuarioactivo: "NO",
        yatieneestelocal: "NO",
      },
      dataobtenida: {},
      mosttrarregistrando: false,
      locales: [],
      links: {
        get_locales: "get_colegios",
        go_asignar: "add_asignaciones",
      },
    };
  },
  mounted() {
    this.get_colegios();
  },
  methods: {
    asignar() {
      this.mosttrarregistrando = false;
      this.dataasignada.registrado = "NO";
      this.dataasignada.tieneusuario = "NO";
      this.dataasignada.usuarioactivo = "NO";
      this.dataasignada.yatieneestelocal = "NO";
      this.dataobtenida = {};
      if (this.registronuevo.cip == null || this.registronuevo.cip == "") {
        return this.completa_form();
      }
      if (this.registronuevo.local == null || this.registronuevo.local == "") {
        return this.completa_form();
      }
      this.cargando = true;
      let formData = new FormData();
      formData.append("cip", this.registronuevo.cip);
      formData.append("local", this.registronuevo.local);
      axios
        .post(
          this.publicPath + this.links.go_asignar,
          formData,
          this.configuracion
        )
        .then((response) => {
          if (response.data.registrando) {
            this.Registradopok();
          } else {
            this.RegistradoFalse();
          }

          if (response.data.yatieneestelocal) {
            this.dataasignada.yatieneestelocal = "SI";
          }

          if (response.data.registrando) {
            this.dataasignada.registrado = "SI";
          }

          if (response.data.tieneusuario) {
            this.dataasignada.tieneusuario = "SI";
          }

          if (response.data.usuarioactivo) {
            this.dataasignada.usuarioactivo = "SI";
          }

          this.dataobtenida = response.data.usuario;
        })
        .catch(err => {    
				      functions.alertas_error(err);
          })
        .finally(() => {
          this.cargando = false;
          this.mosttrarregistrando = true;
        });
    },
    get_colegios() {
      this.cargando = true;
      axios
        .post(this.publicPath + this.links.get_locales)
        .then((response) => {
          console.log(response)
          this.locales = response.data.data;
        })
        .catch(err => {    
            functions.alertas_error(err);
        })
        .finally(() => {
          this.cargando = false;
        });
    },
    completa_form() {
      this.$swal({
        icon: "info",
        title: "completa el formulario",
        text: "completa el formulario antes de registrar!",
        footer:
          '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>',
      });
    },
    Registradopok(nombre) {
      this.$swal({
        icon: "success",
        title: "Registrado",
        text: `El agente ${nombre} fue registrado exitosamente`,
        footer:
          '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>',
      });
    },
    RegistradoFalse() {
      this.$swal({
        icon: "error",
        title: "Error al registrar",
        text: `El agente no fue registrado`,
        footer:
          '<a class="text-danger text-center">Si tienes algún problema comunicate con el departamento de transformación digital - DIVSEDIG - DIRIN</a>',
      });
    },
  },
};
</script>

<style lang="scss" scoped></style>
