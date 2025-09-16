<template>
  <div>
      
      <div class="content-header">
        <div class="d-flex align-items-center">
          <div class="mr-auto">
            <div class="d-inline-block align-items-center">
                <router-link :to="{name:'secretario_personal'}"> 
                <button class="waves-effect waves-light btn btn-social-icon btn-dropbox"><i class="fa fa-mail-reply"></i> Regresar</button>
                </router-link>
            </div>
          </div>
          <!-- <div class="right-title">
            <div class="d-flex mt-10 justify-content-end">
              <div class="d-lg-flex mr-20 ml-10 d-none">
                  <button type="button" class="waves-effect waves-light btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-expanded="false">Reportes Rápidos</button>
                    <div class="dropdown-menu" style="will-change: transform;">
                        <a class="dropdown-item" href="#">Reporte Descuentos PDF</a>
                    </div>
              </div>
              <div class="d-lg-flex mr-20 ml-10 d-none">
                <button type="button" class="waves-effect waves-light btn btn-success dropdown-toggle" data-toggle="dropdown" aria-expanded="false">Opciones Avanzadas</button>
                    <div class="dropdown-menu" style="will-change: transform;">
                        <a class="dropdown-item" href="#">Cancelar todos los descuentos</a>
                    </div>
              </div>
            </div>
          </div> -->
        </div>
		  </div>
     
      <div class="row">
				<div class="box">
					  <div class="box-header">
            <h1 class="mb-0 font-weight-500">  DESCUENTOS PROGRAMADOS</h1>
					  </div>
				      <div class="box-body">
                <table class="table no-margin">
                  <thead>
                      <tr>
                      <th>#</th>
                      <th>Cip</th>
                      <th>Nombre Completo</th>
                      <th>Descuento</th>
                      <th>Fecha Inicio</th>
                      <th>Fecha Retorno</th>
                      <th width='25%'>Acciones</th>
                      </tr>
                  </thead>
                  <tbody v-for="(datareg, indexreg) in personal" :key="indexreg">
                      <tr >
                        <td>
                          {{indexreg+1}}
                        </td>
                        <td>
                          {{datareg.cip}}
                        </td>
                        <td>
                          {{datareg.grado}} {{datareg.ape_paterno}}  {{datareg.ape_materno}} {{datareg.nombres}}
                        </td>
                        <td>
                          {{datareg.descripcion}}
                        </td>
                        <td>
                          {{datareg.fecha_desde}}
                        </td>
                        <td>
                          {{datareg.fecha_hasta}}
                        </td>
                        <td>
                              <!-- <a class="btn btn-success" v-on:click="Actualizar(datareg.iddescuentos)"><i class="fa fa-edit"></i> Actualizar</a> -->
                              <a class="btn btn-danger" v-on:click="Eliminar(datareg.iddescuentos,indexreg)"><i class="fa fa-barcode"></i> Eliminar</a>
                        </td>
                      </tr>
                      
                  </tbody>
                  <infinite-loading @distance="1" @infinite="infiniteHandler">
                        <div slot="no-more">Eso es todo </div>
                        <div slot="spinner">Cargando...</div>
                        <div slot="no-results">Sin resultados</div>
                  </infinite-loading>
                  </table>
					  </div>
				</div>
			</div>
  </div>
</template>

<script>
export default {
  name : 'secretario_personal_descuentos',
  data () {
      return{
        publicPath: document.getElementById("getAsset").src,
          configuracion: {
                headers: {
                    'content-type': 'multipart/form-data',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
          },
          msn: 'welcome',
          personal:[],
          page: 0,
        links:{
          eliminar_descuento:'secretario/personal/eliminar/descuento',
          consulta_descuentos:'secretario/personal/consulta/descuentos?page=',

        }
      }
  },
  mounted() {
  },
  methods: {
    infiniteHandler($state){
				this.page++;
        //  let url = this.publicPath + this.links.consulta_descuentos + this.page;
				axios.get(this.publicPath + this.links.consulta_descuentos + this.page).then(response =>{
					let posts = response.data.data.data;
					if(posts.length){
              this.personal = this.personal.concat(posts)
              console.log(posts);
              $state.loaded()
          }else{
              $state.complete()
          }
				});
		},
    Actualizar(id){
      console.log(id)
    },
    Eliminar(dato,indice){
      Vue.swal({
        title: '¿Deseas Eliminarlo?',
        text: "Al confirmar, no se podrá revertir!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, deseo eliminarlo!',
        cancelButtonText: 'Cancelar',
      }).then((result) => {
        if (result.value) {
          let identificador = dato;
          let formData = new FormData();
          formData.append('identificador', identificador);
          axios.post(this.publicPath + this.links.eliminar_descuento,formData,this.configuracion)
          .then(response => {
            if(response.status == 200){
              this.personal.splice(indice, 1);
              this.Actualizado_ok();
            }else{
              this.Actualizado_error();
            }
          });
        }
      })
    },
    Actualizado_ok(){
      Vue.swal({
            icon: 'success',
            title: 'Correcto...',
            text: 'Los datos ingresados se actualizaron!',
            footer: '<a href>Si tienes algún problema comunicate con área de desarrollo</a>'
      });
    },
    Actualizado_error(){
      Vue.swal({
            icon: 'error',
            title: 'Algo salio mal...',
            text: 'Los datos ingresados no son válidos!',
            footer: '<a href>Si tienes algún problema comunicate con área de desarrollo</a>'
      });
    },
  }
}
</script>

<style>

</style>