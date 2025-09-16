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
        </div>
		  </div>
     
      <div class="row">
				<div class="box">
					  <div class="box-header">
            <h1 class="mb-0 font-weight-500"> PARTE ENCONTRADO</h1>
					  </div>
				      <div class="box-body">
                <h1 v-text="this.$route.params.fecha"></h1>
					  </div>
				</div>
			</div>
  </div>
</template>

<script>
export default {
    name : 'secretario_personal_partes_buscar',
    data () {
        return{
        }
    },
    mounted() {
  },
  methods: {
  }
}
</script>

<style>

</style>