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
          <div class="right-title">
            <div class="d-flex mt-10 justify-content-end">
              <div class="d-lg-flex mr-20 ml-10 d-none">
                  <button type="button" class="waves-effect waves-light btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-expanded="false">Reportes Rápidos</button>
                  <div class="dropdown-menu" style="will-change: transform;">
                      <a class="dropdown-item" href="#">Reporte Lista Completo PDF</a>
                      <a class="dropdown-item" href="#">Reporte Solo Descuentos PDF</a>
                  </div>
              </div>
            </div>
          </div>
        </div>
		  </div>
     
      <div class="row">
				<div class="box">
					  <div class="box-header">
            <h1 class="mb-0 font-weight-500"> CREAR PARTE</h1>
            <br>
            <div class="jumbotrom">
              <div id="parte_encargado_program">
                  <div class="alert alert-info">
                  <h3> FECHA DE PARTE : </h3>
                  <h1>Lunes 27 de Julio de 2020</h1><br>
                  </div>
              </div>
            </div>
            <p>{{this.$route.params.fecha}}</p>
            <p>{{this.$route.params.horario}}</p>
					  </div>
				      <div class="box-body">
                <table class="table no-margin">
                  <thead>
                      <tr>
                      <th>#</th>
                      <th>Cip</th>
                      <th>Nombre Completo</th>
                      <th>Horario</th>
                      <th>Situación</th>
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
                          {{datareg.nombrecompleto}}
                        </td>
                        <td>
                          Horario
                        </td>
                        <td>
                          <p class="text-success">Presente</p>
                          <p class="text-warning">No Paso Lista</p>
                          <p class="text-danger">Falto</p>
                          <p class="text-danger">No Presente a la Lista</p>
                        </td>
                        <td>
                              <a class="btn btn-primary"><i class="fa fa-vcard"></i> 
                                Pasar Lista
                              </a>
                              <a class="btn btn-danger"><i class="fa fa-vcard"></i> 
                                Volver a pasar Lista
                              </a>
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
    name : 'secretario_personal_partes_crear',
    data () {
        return{
            msn: 'welcome',
            personal_encargado:[],
            personal_disponible:[],
            personal_descuentos:[],
            page: 0
        }
    },
    mounted() {
  },
  methods: {
    infiniteHandler($state){
				this.page++;
         let url = '/secretario/personal/consulta/lista?page=' + this.page;
				axios.get(url).then(response =>{
					let posts = response.data.data.data;
					if(posts.length){
              this.personal = this.personal.concat(posts)
              $state.loaded()
          }else{
              $state.complete()
          }
				});
			}
  }
}
</script>

<style>

</style>