<template>
<div>
		<hr>
		<router-link :to="{name:'secretario_personal'}"> 
          <button class="waves-effect waves-light btn btn-social-icon btn-dropbox"><i class="fa fa-mail-reply"></i> Regresar</button>
        </router-link>
		<hr>
	<div class="box box-default">
			<div class="box-header with-border">
			  <h4 class="box-title">CONSULTAR ANTES DE REGISTRAR</h4>
			  
			</div>
			<!-- /.box-header -->
			<div class="box-body wizard-content">
				<div class="row">
					<div class="col-md-4"></div>
					<div class="col-md-4"> 
						
						<!-- Morbi ac mi vel tellus condimentum semper. In nec finibus erat. Sed ultrices ligula mi, a euismod. -->
						<div class="form-group">
							<label>Ingrese el CIP :</label>
							<input type="number" class="form-control" v-model="personal_cip"> 
						</div>
						<div class="form-group">
							<label>Siglas de documento de cambio :</label>
							<input type="text" class="form-control" v-model="documento_cambio"> 
						</div>
						<div class="form-group row">
							<label>Fecha de documento de cambio :</label>
							<div class="col-sm-12">
								<input class="form-control" type="date" v-model="fecha_cambio">
							</div>
						</div>
						<div class="form-group">
							<p class="text-warning"><i class="mdi mdi-security"></i>Recuerda que tu consulta será auditada</p>
							<button type="button" class="waves-effect waves-light btn btn-social-icon btn-dropbox" v-on:click="buscar()">Buscar</button> 
						</div>
					</div>
					<div class="col-md-4"></div>
				</div>
			</div>
			<!-- /.box-body -->
	</div>

	<div class="box box-default">
		<div class="box-header with-border">
			<h3 class="box-title" v-if="encontrado==1">
				<button type="button" class="waves-effect waves-circle btn btn-circle btn-warning btn-lg mb-5"><i class="mdi mdi-check"></i></button><a class="text-warning"> NO DISPONIBLE. YA SE ENCUENTRA REGISTRADO</a>
			</h3>
			<h3 class="box-title" v-if="encontrado==3">
				<button type="button" class="waves-effect waves-circle btn btn-circle btn-danger btn-lg mb-5"><i class="mdi mdi-check"></i></button><a class="text-danger"> NO EXISTE</a>
			</h3>
		</div>
		<div class="box-body wizard-content" v-if="encontrado==1">
			<table class="table no-margin">
			<thead>
				<tr>
				<th>Cip</th>
				<th>Grado</th>
				<th>Nombres</th>
				<th>Apellidos</th>
				<th>Cargo</th>
				<th>Unidad</th>
				<th>Informar</th>
				</tr>
			</thead>
			<tbody>
				<tr v-for="(datareg, indexreg) in personal_ocupado" :key="indexreg">
					<td>
						{{datareg.cip}}
					</td>
					<td>
						{{datareg.grado}} PNP
					</td>
					<td>
						{{datareg.nombres}}
					</td>
					<td>
						{{datareg.ape_paterno}} {{datareg.ape_materno}}
					</td>
					<td>
						{{datareg.cargodes}}
					</td>
					<td>
						<p> {{datareg.unidaddes}}</p>
						<p> Telefeno de unidad : {{datareg.uni_telefono}}</p>
						<p> Celular de unidad : {{datareg.uni_celular}}</p>
					</td>
					<td>
						<p><button type="button" class="btn btn-warning" v-on:click="informar(datareg.nombres,datareg.ape_paterno,datareg.ape_materno,datareg.unidaddes,datareg.unidad,datareg.cip)">Informar a la unidad</button></p>
					</td>
				</tr>
			</tbody>
			</table>				
			
		</div>
	</div>

	<div class="box box-default" v-if="encontrado==2 || encontrado==4">
		<div class="box-header with-border">
			<h1>
				<button type="button" class="waves-effect waves-circle btn btn-circle btn-success btn-lg mb-5"><i class="mdi mdi-check"></i></button><a class="text-success"> DISPONIBLE. CONTINUE CON EL REGISTRO</a>
			</h1>
		</div>
		<img v-show="cargando == true" :src="`${publicPath}images/cargando.gif`">
		<div class="box" v-show="cargando == false">
			<form-wizard
			title="Registro Personal" 
			subtitle=""
			back-button-text="Anterior"
			nextButtonText="Siguiente"
			finish-button-text="Finalizar"
			@on-complete="agregar"
			color="#009db0"
			>
			<!-- @submit.prevent="agregar" -->
			<tab-content title="Datos Personales" :before-change="validateAsyncDatosPrincipales">
						<div class="box-header with-border">
						<h4 class="box-title" >DATOS DE AGENTE</h4>
						</div>
						<div class="box-body">
								<div class="box box-outline-successwizard-content">
									<div class="row">
										<div class="col-5">
											<div class="form-group row">
												<label for="example-search-input" class="col-sm-4 col-form-label">Fecha de nacimiento</label>
												<div class="col-sm-8">
													<p class="form-control" v-text="personal_encontrado.fecha_nacimiento" readonly></p>
												</div>
											</div>
											<div class="form-group row">
												<label for="example-search-input" class="col-sm-4 col-form-label">Departamento de nacimiento</label>
												<div class="col-sm-8">
													<v-select v-model.number="personal_encontrado.departamento" :options="tipodepartamento" :reduce="tipodepartamento => tipodepartamento.iddepartamento" label="opcion" @input="obtener_provincia_nacimiento" class="style-chooser"></v-select>
												</div>
											</div>
											<div class="form-group row">
												<label for="example-search-input" class="col-sm-4 col-form-label">Provincia de nacimiento</label>
												<div class="col-sm-8">
													<v-select v-model.number="personal_encontrado.provincia" :options="tipoprovincia" :reduce="tipoprovincia => tipoprovincia.idprovincia" label="opcion" @input="obtener_distrito_nacimiento" class="style-chooser"></v-select>
												</div>
											</div>
											<div class="form-group row">
												<label for="example-search-input" class="col-sm-4 col-form-label">Distrito de nacimiento</label>
												<div class="col-sm-8">
													<v-select v-model.number="personal_encontrado.distrito" :options="tipodistrito" :reduce="tipodistrito => tipodistrito.iddistrito" label="opcion" class="style-chooser"></v-select>
												</div>
											</div>
											<br>
											<div class="form-group row">
												<label for="example-text-input" class="col-sm-2 col-form-label">Cip</label>
												<div class="col-sm-10">
													<p class="form-control" v-text="personal_encontrado.cip" readonly></p>
												</div>
											</div>
											<div class="form-group row">
												<label for="example-search-input" class="col-sm-2 col-form-label">Dni</label>
												<div class="col-sm-10">
													<p class="form-control" v-text="personal_encontrado.dni" readonly></p>
												</div>
											</div>
											
											<div class="form-group row">
												<label for="example-search-input" class="col-sm-2 col-form-label">Sexo</label>
												<div class="col-sm-10">
													<p class="form-control" v-text="personal_encontrado.sexo" readonly></p>
												</div>
											</div>
											<div class="form-group row">
												<label for="example-search-input" class="col-sm-2 col-form-label">Grupo Sanguineo</label>
												<div class="col-sm-10">
													<p class="form-control" v-text="personal_encontrado.sangre" readonly></p>
												</div>
											</div>
											<div class="form-group row">
												<label for="example-search-input" class="col-sm-2 col-form-label">Fecha Ingreso</label>
												<div class="col-sm-10">
													<p class="form-control" v-text="personal_encontrado.fecha_ingreso" readonly></p>
												</div>
											</div>
											<div class="form-group row">
												<label for="example-search-input" class="col-sm-2 col-form-label">Fecha Egreso</label>
												<div class="col-sm-10">
													<p class="form-control" v-text="personal_encontrado.fecha_egreso" readonly></p>
												</div>
											</div>
										</div>
										<div class="col-2">
										</div>
										<div class="col-5">
											<div class="form-group row">
												<label for="example-search-input" class="col-sm-2 col-form-label">Grado</label>
												<div class="col-sm-10">
													<v-select v-model="personal_encontrado.gradoid" :options="tipogrados" :reduce="tipogrados => tipogrados.id" label="nombre" class="style-chooser"></v-select>
												</div>
											</div>
											<div class="form-group row">
												<label for="example-search-input" class="col-sm-2 col-form-label">Nombres</label>
												<div class="col-sm-10">
													<p class="form-control" v-text="personal_encontrado.nombres" readonly></p>
												</div>
											</div>
											<div class="form-group row">
												<label for="example-search-input" class="col-sm-2 col-form-label">Apellido paterno</label>
												<div class="col-sm-10">
													<p class="form-control" v-text="personal_encontrado.paterno" readonly></p>
												</div>
											</div>
											<div class="form-group row">
												<label for="example-search-input" class="col-sm-2 col-form-label">Apellidos materno</label>
												<div class="col-sm-10">
													<p class="form-control" v-text="personal_encontrado.materno" readonly></p>
												</div>
											</div>
											<br>
											<div class="form-group row">
												<label for="example-text-input" class="col-sm-2 col-form-label">Cargo</label>
												<div class="col-sm-10">
													<v-select v-model.number="personal_encontrado.cargo" :options="tipocargos" :reduce="tipocargos => tipocargos.id" label="nombre" class="style-chooser"></v-select>
												</div>
											</div>
											<div class="form-group row">
												<label for="example-search-input" class="col-sm-2 col-form-label">Sede</label>
												<div class="col-sm-10">
													<select class="form-control" v-model.number="personal_encontrado.sede">
														<option v-for="(datos,indice) in tiposedes" :key="indice" :value="datos.id">
														{{datos.nombre}}
														</option>
													</select>
												</div>
											</div>
											<div class="form-group row">
												<label for="example-text-input" class="col-sm-2 col-form-label">Foto Actual</label>
												<div class="col-sm-10 justify-content-center">
													<input type="file" v-on:change="previewImage" accept="image/*" class="form-control" >
													<p class="text-success">Extesion | jpg / jpeg / png</p>
													<p class="text-success">Si no tiene una foto actual, use su camara de celular</p>
													<br>
													<img class="preview" :src="`${publicPath}images/fotoejemplo.jpg`" width="50%" height="250px" v-if="imagen.imagedata == ''">
													<img class="preview" :src="imagen.imagemini" width="50%" height="250px" v-if="imagen.imagemini.length > 0">
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="row" v-if="ErroOne">
									<div class="box-body bg-danger">
										<p>Completa correctamento todos los campos solicitados</p>
									</div>
								</div>
						</div>
			</tab-content>
			<tab-content title="Datos Secundarios" >
				<!-- <div class="box-header with-border">
					<h4 class="box-title text-info">FICHA DE DATOS</h4>
				</div> -->
				<!-- /.box-header -->
				<div class="box-body wizard-content" >
					<div class="box box-outline-successwizard-content">
						<div class="row">
							<div class="col-5">
								<!-- sobre contacto -->
								<section>
									<h4 class="box-title text-info">DETALLES DE CONTACTO</h4>
									<div class="form-group row">
										<label for="example-text-input" class="col-sm-2 col-form-label">Celular Personal</label>
										<div class="col-sm-10">
											<input class="form-control" type="number" v-model="numeropersonal" required>
										</div>
									</div>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-2 col-form-label">Celular Asignado</label>
										<div class="col-sm-10">
											<input class="form-control" type="number" v-model="numeroasignado">
										</div>
									</div>
									<div class="form-group row">
										<label for="example-text-input" class="col-sm-2 col-form-label">Telefono Personal</label>
										<div class="col-sm-10">
											<input class="form-control" type="number" v-model="telefonopersonal">
										</div>
									</div>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-2 col-form-label">Telefono Asignado</label>
										<div class="col-sm-10">
											<input class="form-control" type="number" v-model="telefonoasignado">
										</div>
									</div>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-2 col-form-label">@Correo Personal</label>
										<div class="col-sm-10">
											<input class="form-control" type="email" v-model="correopersonal" required>
										</div>
									</div>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-2 col-form-label">@Correo Institucional</label>
										<div class="col-sm-10">
											<input class="form-control" type="email" v-model="correoinstitucional">
										</div>
									</div>

								</section>
								<!-- sobre contacto familiar -->
								<section>
									<h4 class="box-title text-info">SOBRE EL CONTACTO DE EMERGENCIA</h4>
									<div class="form-group row">
										<label for="example-text-input" class="col-sm-4 col-form-label">Familiar de contacto</label>
										<div class="col-sm-8">
											<v-select v-model.number="nuevotipofamiliar" :options="tipofamiliar" :reduce="tipofamiliar => tipofamiliar.id" label="nombre" class="style-chooser"></v-select>
										</div>
									</div>
									<div class="form-group row" v-if="nuevotipofamiliar != 0">
										<label for="example-search-input" class="col-sm-4 col-form-label">Nombre del familiar</label>
										<div class="col-sm-8">
											<input class="form-control" type="text" v-model.trim="nuevonombrefamiliar">
										</div>
									</div>
									<div class="form-group row" v-if="nuevotipofamiliar != 0">
										<label for="example-search-input" class="col-sm-4 col-form-label">Número telefonico del familiar</label>
										<div class="col-sm-8">
											<input class="form-control" type="text" v-model.trim="nuevotelefonofamiliar">
										</div>
									</div>
								</section>
								<!-- sobre fisico -->
								<section>
									<h4 class="box-title text-info">DETALLES FISICOS</h4>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">Estatura - Talla</label>
										<div class="col-sm-8">
											<input class="form-control" type="text" v-model.trim="detallesfisicos.talla">
										</div>
									</div>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">Peso Corporal</label>
										<div class="col-sm-8">
											<input class="form-control" type="text" v-model.trim="detallesfisicos.peso">
										</div>
									</div>
									<!-- <div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">Grupo Sanguineo</label>
										<div class="col-sm-8">
											<input class="form-control" type="text" v-model.trim="detallesfisicos.sangre">
										</div>
									</div> -->
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">Talla calzado</label>
										<div class="col-sm-8">
											<input class="form-control" type="text" v-model.trim="detallesfisicos.calzado">
										</div>
									</div>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">Talla gorra</label>
										<div class="col-sm-8">
											<input class="form-control" type="text" v-model.trim="detallesfisicos.gorra">
										</div>
									</div>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">Talla camisa</label>
										<div class="col-sm-8">
											<input class="form-control" type="text" v-model.trim="detallesfisicos.camisa">
										</div>
									</div>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">Talla Chompa</label>
										<div class="col-sm-8">
											<input class="form-control" type="text" v-model.trim="detallesfisicos.chompa">
										</div>
									</div>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">Talla Pantalon</label>
										<div class="col-sm-8">
											<input class="form-control" type="text" v-model.trim="detallesfisicos.pantalon">
										</div>
									</div>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">Talla Casaca</label>
										<div class="col-sm-8">
											<input class="form-control" type="text" v-model.trim="detallesfisicos.casaca">
										</div>
									</div>
									
								</section>
								<!-- sobre redes sociales -->
								<section>		
									<h4 class="box-title text-info">DETALLES DE REDES SOCIALES</h4>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-2 col-form-label">ID-FACEBOOK</label>
										<div class="col-sm-10">
											<input class="form-control" type="text" v-model="detallesRedesSociales.facebook">
										</div>
									</div>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-2 col-form-label">@INSTAGRAM</label>
										<div class="col-sm-10">
											<input class="form-control" type="text" v-model="detallesRedesSociales.instagram">
										</div>
									</div>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-2 col-form-label">@TIKTOK</label>
										<div class="col-sm-10">
											<input class="form-control" type="text" v-model="detallesRedesSociales.tiktok">
										</div>
									</div>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-2 col-form-label">@TWITTER</label>
										<div class="col-sm-10">
											<input class="form-control" type="text" v-model="detallesRedesSociales.twitter">
										</div>
									</div>
								</section>
								<!-- sobre otros datos -->
								<section>
									<h4 class="box-title text-info">SELECCIONAR OTROS DATOS</h4>
									<div class="form-group row">
										<div class="col-sm-12">
											<div class="box box-bordered border-primary">
												<div class="box-body">
													<input type="checkbox" id="1" value="judicial" class="chk-col-success" v-model="checkedNames">
													<label for="1">TIENE PROCESO JUDICIAL</label>
													<hr>
													<input type="checkbox" id="2" value="administrativo" class="chk-col-success" v-model="checkedNames">
													<label for="2">TIENE PROCESO ADMINISTRATIVO</label>
													<hr>
													<input type="checkbox" id="3" value="correlativo" class="chk-col-success" v-model="checkedNames">
													<label for="3">TIENE CORRECTIVO</label>
													<hr>
													<input type="checkbox" id="4" value="suspension" class="chk-col-success" v-model="checkedNames">
													<label for="4">TIENE SUSPENSIONES</label>
													<hr>
													<input type="checkbox" id="5" value="condecoracion" class="chk-col-success" v-model="checkedNames">
													<label for="5">TIENE CONDECORACIONES</label>
													<hr>
													<input type="checkbox" id="6" value="descanso" class="chk-col-success" v-model="checkedNames">
													<label for="6">TIENE DESCANSO MEDICO</label>
													<hr>
													<input type="checkbox" id="7" value="ficha" class="chk-col-success" v-model="checkedNames">
													<label for="7">PASO FICHA MEDICA ANUAL</label>
													<hr>
													<input type="checkbox" id="8" value="poligrafia" class="chk-col-success" v-model="checkedNames">
													<label for="8">PASO EXAMEN DE POLIGRAFIA</label>
													<hr>
													<input type="checkbox" id="9" value="extranjero" class="chk-col-success" v-model="checkedNames">
													<label for="9">VIAJO AL EXTRANJERO</label>
												</div>
											</div>
										</div>
									</div>
								</section>
							</div>
							<div class="col-2">
							</div>
							<div class="col-5">
								<!-- estado civil -->
								<section>
									<h4 class="box-title text-info">DETALLES DEL ESTADO CIVIL</h4>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">ESTADO CIVIL</label>
										<div class="col-sm-8">
											<v-select v-model="detalleestadocivil" :options="tipo_estado_civil" :reduce="tipo_estado_civil => tipo_estado_civil.id" label="descripcion" class="style-chooser"></v-select>
										</div>
									</div>
								</section>
								<!-- sobre transito -->
								<section>
									<h4 class="box-title text-info">DETALLES DE TRANSITO - DOMICILIO</h4>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">Departamento</label>
										<div class="col-sm-8">
											<v-select v-model.number="detallesTransito.departamento" :options="tipodepartamento" :reduce="tipodepartamento => tipodepartamento.iddepartamento" label="opcion" @input="obtener_provincia" class="style-chooser"></v-select>
										</div>
									</div>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">Provincia</label>
										<div class="col-sm-8">
											<v-select v-model.number="detallesTransito.provincia" :options="tipoprovincia" :reduce="tipoprovincia => tipoprovincia.idprovincia" label="opcion" @input="obtener_distrito" class="style-chooser"></v-select>
										</div>
									</div>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">Distrito</label>
										<div class="col-sm-8">
											<v-select v-model.number="detallesTransito.distrito" :options="tipodistrito" :reduce="tipodistrito => tipodistrito.iddistrito" label="opcion" class="style-chooser"></v-select>
										</div>
									</div>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">Geolocalizar Direccion Domiciliaria</label>
										<div class="col-sm-8">
											<a class="form-control btn btn-success" type="text" v-on:click="modalgeo()" > Geolocalizar </a>
										</div>
									</div>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-6 col-form-label">Direccion Domiciliaria</label>
										<div class="col-sm-6">
											<input class="form-control" type="text" v-model="detallesTransito.domicilio">
										</div>
									</div>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">Comisaria</label>
										<div class="col-sm-8">
											<input class="form-control" type="text" v-model="detallesTransito.comisaria">
										</div>
									</div>
								</section>
								<!-- licencia conducir-->
								<section>
									<h4 class="box-title text-info">SOBRE LICENCIA DE CONDUCTOR "CARROS"</h4>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">TIENE LICENCIA DE CONDUCIR</label>
										<div class="col-sm-8">
											<v-select v-model="tienelicencia" :options="preguntas_si_no" :reduce="preguntas_si_no => preguntas_si_no.id" label="descripcion" class="style-chooser" @input="no_hay_licencia()"></v-select>
										</div>
									</div>
									<div class="form-group row" v-if="tienelicencia == 'SI'">
										<label for="example-search-input" class="col-sm-4 col-form-label">NUMERO DE LICENCIA</label>
										<div class="col-sm-8">
											<input class="form-control" type="text" v-model="numerolicencia">
										</div>
									</div>
									<div class="form-group row" v-if="tienelicencia == 'SI'">
										<label for="example-search-input" class="col-sm-4 col-form-label">CATEGORIA</label>
										<div class="col-sm-8">
											<input class="form-control" type="text" v-model="categorialicencia">
										</div>
									</div>
									<div class="form-group row" v-if="tienelicencia == 'SI'">
										<label for="example-search-input" class="col-sm-4 col-form-label">FECHA VENCIMIENTO</label>
										<div class="col-sm-8">
											<input class="form-control" type="date" v-model="fechavenccelicencia">
										</div>
									</div>

								</section>
								<!-- Armamento -->
								<section>
									<h4 class="box-title text-info">SOBRE ARMAMENTO</h4>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">TIENE ARMAMENTO</label>
										<div class="col-sm-8">
											<v-select v-model="tieneArmamento" :options="preguntas_si_no" :reduce="preguntas_si_no => preguntas_si_no.id" label="descripcion" class="style-chooser" @input="no_hay_armamento()"></v-select>
										</div>
									</div>
									<div class="form-group row" v-if="tieneArmamento == 'SI'">
										<label for="example-search-input" class="col-sm-4 col-form-label">CANTIDAD DE ARMAS PARTICULARES</label>
										<div class="col-sm-8">
											<input class="form-control" type="number" @input="crear_detalles_armas_particulares()" v-model.number="totalarmas_particulares">
										</div>
										<!-- <div class="col-sm-4">
											<a v-on:click="crear_detalles_armas_particulares()" type="button" class="form-control btn btn-info">Registrar Detalles</a>
										</div> -->
									</div>
									<div class="form-group row" v-if="tieneArmamento == 'SI'">
										<label for="example-search-input" class="col-sm-4 col-form-label">CANTIDAD DE ARMAS DEL ESTADO</label>
										<div class="col-sm-8">
											<input @input="crear_detalles_armas_estado()" class="form-control" type="number" v-model.number="totalarmas_delestado">
										</div>
										<!-- <div class="col-sm-4">
											<a v-on:click="crear_detalles_armas_estado()" type="button" class="form-control btn btn-info">Registrar Detalles</a>
										</div> -->
									</div>
									<!-- Si tiene armamento -->
									<div class="table-responsive" v-if="totalarmas_particulares > 0">
                                            <table class="table no-margin">
                                                <tbody>
                                                    <tr v-for="(contenido, index) in detallesarmamento_particular" :key="index">
                                                        <td>
															<h4 class="box-title text-success">ARMAMENTO PARTICULAR NRO°{{index+1}}</h4>
															<div class="form-group row">
																<label for="example-search-input" class="col-sm-2 col-form-label">MARCA</label>
																<div class="col-sm-10">
																	<input class="form-control" type="text" v-model="detallesarmamento_particular[index].marca">
																</div>
															</div>
															<div class="form-group row">
																<label for="example-search-input" class="col-sm-2 col-form-label">TIPO</label>
																<div class="col-sm-10">
																	<input class="form-control" type="text" v-model="detallesarmamento_particular[index].tipo">
																</div>
															</div>
															<div class="form-group row">
																<label for="example-search-input" class="col-sm-2 col-form-label">CAL</label>
																<div class="col-sm-10">
																	<input class="form-control" type="text" v-model="detallesarmamento_particular[index].cal">
																</div>
															</div>
															<div class="form-group row">
																<label for="example-search-input" class="col-sm-2 col-form-label">SERIE</label>
																<div class="col-sm-10">
																	<input class="form-control" type="text" v-model="detallesarmamento_particular[index].serie">
																</div>
															</div>
															<div class="form-group row">
																<label for="example-search-input" class="col-sm-2 col-form-label">LICENCIA</label>
																<div class="col-sm-10">
																	<input class="form-control" type="text" v-model="detallesarmamento_particular[index].licencia">
																</div>
															</div>
															<div class="form-group row">
																<label for="example-search-input" class="col-sm-2 col-form-label">CAF</label>
																<div class="col-sm-10">
																	<input class="form-control" type="text" v-model="detallesarmamento_particular[index].caf">
																</div>
															</div>


														</td>
													</tr>
												</tbody>
											</table>
									</div>
									<div class="table-responsive" v-if="totalarmas_delestado > 0">
                                            <table class="table no-margin">
                                                <tbody>
                                                    <tr v-for="(contenido, index) in detallesarmamento_estado" :key="index">
                                                        <td>
															<h4 class="box-title text-success">ARMAMENTO DEL ESTADO NRO°{{index+1}}</h4>
															<div class="form-group row">
																<label for="example-search-input" class="col-sm-2 col-form-label">MARCA</label>
																<div class="col-sm-10">
																	<input class="form-control" type="text" v-model="detallesarmamento_estado[index].marca">
																</div>
															</div>
															<div class="form-group row">
																<label for="example-search-input" class="col-sm-2 col-form-label">TIPO</label>
																<div class="col-sm-10">
																	<input class="form-control" type="text" v-model="detallesarmamento_estado[index].tipo">
																</div>
															</div>
															<div class="form-group row">
																<label for="example-search-input" class="col-sm-2 col-form-label">CAL</label>
																<div class="col-sm-10">
																	<input class="form-control" type="text" v-model="detallesarmamento_estado[index].cal">
																</div>
															</div>
															<div class="form-group row">
																<label for="example-search-input" class="col-sm-2 col-form-label">SERIE</label>
																<div class="col-sm-10">
																	<input class="form-control" type="text" v-model="detallesarmamento_estado[index].serie">
																</div>
															</div>
															<div class="form-group row">
																<label for="example-search-input" class="col-sm-2 col-form-label">LICENCIA</label>
																<div class="col-sm-10">
																	<input class="form-control" type="text" v-model="detallesarmamento_estado[index].licencia">
																</div>
															</div>
															<div class="form-group row">
																<label for="example-search-input" class="col-sm-2 col-form-label">CAF</label>
																<div class="col-sm-10">
																	<input class="form-control" type="text" v-model="detallesarmamento_estado[index].caf">
																</div>
															</div>


														</td>
													</tr>
												</tbody>
											</table>
									</div>
								</section>
								<!-- profesiones -->
								<section>
									<h4 class="box-title text-info">PROFESIONES</h4>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">TIENE PROFESIONES</label>
										<div class="col-sm-8">
											<v-select v-model="tieneprofesiones" :options="preguntas_si_no" :reduce="preguntas_si_no => preguntas_si_no.id" label="descripcion" class="style-chooser" @input="no_hay_profesiones()"></v-select>
										</div>
									</div>
										<div class="form-group row" v-if="tieneprofesiones == 'SI'">
										<label for="example-search-input" class="col-sm-4 col-form-label">CANTIDAD DE PROFESIONES</label>
										<div class="col-sm-8">
											<input class="form-control" type="number" @input="crear_detalles_profesiones()" v-model.number="total_profesiones">
										</div>
									</div>
									<div class="table-responsive" v-if="total_profesiones > 0">
                                            <table class="table no-margin">
                                                <tbody>
                                                    <tr v-for="(contenido, index) in detalles_profesiones" :key="index">
                                                        <td>
															<h4 class="box-title text-success">PROFESION NRO°{{index+1}}</h4>
															<div class="form-group row">
																<label for="example-search-input" class="col-sm-2 col-form-label">NOMBRE DE PROFESION</label>
																<div class="col-sm-10">
																	<input class="form-control" type="text" v-model="detalles_profesiones[index].nombre">
																</div>
															</div>
														</td>
													</tr>
												</tbody>
											</table>
									</div>
									
								</section>
								<!-- enfermedades cronicas -->
								<section>
									<h4 class="box-title text-info">ENFERMEDADES CRONICAS</h4>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">TIENE ENFERMEDADES CRONICAS</label>
										<div class="col-sm-8">
											<v-select v-model="tieneenfermedadcronica" :options="preguntas_si_no" :reduce="preguntas_si_no => preguntas_si_no.id" label="descripcion" class="style-chooser" @input="no_hay_enfermedades()"></v-select>
										</div>
									</div>
										<div class="form-group row" v-if="tieneenfermedadcronica == 'SI'">
										<label for="example-search-input" class="col-sm-4 col-form-label">CANTIDAD DE ENFERMEDADES</label>
										<div class="col-sm-8">
											<input class="form-control" type="number" @input="crear_detalles_enfermedades()" v-model.number="total_enfermedades">
										</div>
									</div>
									<div class="table-responsive" v-if="total_enfermedades > 0">
                                            <table class="table no-margin">
                                                <tbody>
                                                    <tr v-for="(contenido, index) in detalles_enfermedadescronicas" :key="index">
                                                        <td>
															<h4 class="box-title text-success">ENFERMEDAD NRO°{{index+1}}</h4>
															<div class="form-group row">
																<label for="example-search-input" class="col-sm-2 col-form-label">NOMBRE DE ENFERMEDAD</label>
																<div class="col-sm-10">
																	<input class="form-control" type="text" v-model="detalles_enfermedadescronicas[index].nombre">
																</div>
															</div>
														</td>
													</tr>
												</tbody>
											</table>
									</div>
									
								</section>
								<!-- alergias y medicamento -->
								<section>
									<h4 class="box-title text-info">ALERGIAS A MEDICAMENTO Y ALIMENTOS</h4>
									<div class="form-group row">
										<label for="example-search-input" class="col-sm-4 col-form-label">TIENE ALERGIAS</label>
										<div class="col-sm-8">
											<v-select v-model="tienealergias" :options="preguntas_si_no" :reduce="preguntas_si_no => preguntas_si_no.id" label="descripcion" class="style-chooser" @input="no_hay_alergias()"></v-select>
										</div>
									</div>
										<div class="form-group row" v-if="tienealergias == 'SI'">
										<label for="example-search-input" class="col-sm-4 col-form-label">CANTIDAD DE ENFERMEDADES</label>
										<div class="col-sm-8">
											<input class="form-control" type="number" @input="crear_detalles_alergias()" v-model.number="total_alergias">
										</div>
									</div>
									<div class="table-responsive" v-if="total_alergias > 0">
                                            <table class="table no-margin">
                                                <tbody>
                                                    <tr v-for="(contenido, index) in detalles_lasalergias" :key="index">
                                                        <td>
															<h4 class="box-title text-success">ALERGIA NRO°{{index+1}}</h4>
															<div class="form-group row">
																<label for="example-search-input" class="col-sm-2 col-form-label">NOMBRE DE ALERGIA</label>
																<div class="col-sm-10">
																	<input class="form-control" type="text" v-model="detalles_lasalergias[index].nombre">
																</div>
															</div>
														</td>
													</tr>
												</tbody>
											</table>
									</div>
								</section>

								
							</div>
							
						</div>
					</div>
				</div>
				<!-- /.box-body -->
			</tab-content>
			</form-wizard>
		</div>
	</div>
     <!-- Modal-Informar -->
    <div class="modal modal-fill fade" data-backdrop="false" id="modal-informar" tabindex="-1">
      <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
        <h4 class="box-title text-white"><i class="si-docs si mr-15"></i>INFORMAR A {{informar_unidad.unidad}} SOBRE CAMBIO DE PERSONAL A TU UNIDAD</h4>
        <button type="button" class="close" data-dismiss="modal">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">
			<div class="form-group row">
				<label for="example-date-input" class="col-sm-2 col-form-label">Agente</label>
				<div class="col-sm-10">
				<span class="form-control" v-text="informar_unidad.agente"></span>
				</div>
			</div>
			<div class="form-group row">
				<label for="example-date-input" class="col-sm-2 col-form-label">Descripcion</label>
				<div class="col-sm-10">
				<textarea class="form-control"></textarea>
				</div>
			</div>
        <br>
        <p class="text-success"> * Aparecera una alerta en la bandeja de la unidad</p>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-rounded btn-danger" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-rounded btn-primary float-right" v-on:click="registrarinforme">Registrar</button>
        </div>
      </div>
      </div>
    </div>
	<!-- Modal-geo -->
    <div class="modal modal-fill fade" data-backdrop="false" id="modalGeo" tabindex="-1">
      <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
        <h4 class="box-title text-white"><i class="si-docs si mr-15"></i>SELECCIONAR DOMICILIO EN EL GOOGLE MAPS</h4>
        <button type="button" class="close" data-dismiss="modal">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">
			<GmapMap style="width: 600px; height: 400px;" :zoom="12" :center="center"
				ref="map" @click="clicked">
				<GmapMarker v-if="start" :position="start.latLng" label="Domicilio"  />
			</GmapMap>
        </div>
        <div class="modal-footer">
        	<button type="button" class="btn btn-rounded btn-danger" data-dismiss="modal">CERRAR</button>
			<button type="button" class="btn btn-rounded btn-primary" data-dismiss="modal">ACEPTAR UBICACION</button>
        </div>
      </div>
      </div>
    </div>
    
</div>
    
</template>

<script>
export default {
	name : 'secretario_personal_registro',
    data () {
        return{
			informar_unidad: {
				agente: "",
				unidad: "",
				codigounidad: null,
				cip: null,
				descripcion: null
			},
			preguntas_si_no: [
               {"id" : "NO" , "descripcion" : "NO"},
               {"id" : "SI" , "descripcion" : "SI"},
            ],
			tipo_estado_civil: [
				{"id" : "SOLTERO(A) CON CONVIVIENTE" , "descripcion" : "SOLTERO(A) CON CONVIVIENTE"},
               	{"id" : "SOLTERO(A)" , "descripcion" : "SOLTERO(A)"},
               	{"id" : "CASADO(A)" , "descripcion" : "CASADO(A)"},
				{"id" : "DIVORCIADO(A)" , "descripcion" : "DIVORCIADO(A)"},
				{"id" : "VIUDO(A)" , "descripcion" : "VIUDO(A)"},
            ],
			ErroTwo: false,
			ErroOne: false,
			cargando: false,
			imagen:{
				imagedata: '',
            	imagemini: ''
			},
			encontrado:0,
			personal_cip:0,
			documento_cambio: '',
			fecha_cambio: '',
			personal_ocupado:[],
			personal_encontrado:{
				cip : 0,
				dni: 0,
				gradoid: 0,
				nombres: "",
				paterno: "",
				materno: "",
				cargo: 0,
				sede: 0,
				grado: "",
				codofin: 0,
				sexo:"SIN DEFINIR",
				sangre:"",
				fecha_ingreso:"",
				fecha_egreso:"",
				fecha_nacimiento:"",
				departamento: 0,
				provincia: 0,
				distrito: 0

			},
			tiposedes:[],
			tipocargos:[],
			tipofamiliar:[],
			tipogrados:[],
			// CHEKS
			checkedNames: [],
			//estadocivil
			detalleestadocivil: "SOLTERO(A) CON CONVIVIENTE",
			//licencia
			tienelicencia: "NO",
			numerolicencia: "",
			categorialicencia: "",
			fechavenccelicencia: "",
			//profesiones
			tieneprofesiones: "NO",
			total_profesiones: 0,
			detalles_profesiones: [],
			//alergias
			tienealergias: "NO",
			total_alergias: 0,
			detalles_lasalergias: [],
			//enfermedades
			tieneenfermedadcronica: "NO",
			total_enfermedades: 0,
			detalles_enfermedadescronicas: [],
			//armamento
			tieneArmamento: "NO",
			totalarmas_particulares: 0,
			totalarmas_delestado: 0,
			detallesarmamento_particular: [],
			detallesarmamento_estado: [],
			detallesfisicos: {
				talla:"",
				peso:"",
				sangre:"",
				calzado:"",
				gorra:"",
				camisa:"",
				chompa:"",
				pantalon:"",
				casaca:"",
			},
			detallesRedesSociales: {
				facebook:"NO TENGO FACEBOOK",
				instagram:"NO TENGO INSTAGRAM",
				tiktok:"NO TENGO TIKTOK",
				twitter:"NO TENGO TWITTER",
			},
			detallesTransito: {
				departamento:0,
				provincia:0,
				distrito:0,
				domicilio:"DOMICILIO S/N",
				comisaria:"COMISARIA S/N",
			},
			telefonopersonal: 0,
			telefonoasignado: 0,
			numeropersonal: 0,
			numeroasignado: 0,
			nuevotipofamiliar: 0,
			nuevotelefonofamiliar: 0,
			nuevonombrefamiliar: '',
			correopersonal: '',
			correoinstitucional: '',
			publicPath: document.getElementById("getAsset").src,
            configuracion: {
                headers: {
                    'content-type': 'multipart/form-data',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,

                }
			},
			links: {
				consulta : 'gestion_personal/consulta_cip',
				registrar : 'gestion_personal/add',
				registrarinforme : 'gestion_personal/registrar_informe',
				tiposedes : 'api/tiposedes',
				tipocargos : 'api/tipocargos',
				tipofamiliar : 'api/tipofamiliar',
				tipogrados : 'api/tipogrados',
				tipodepartamento : 'api/tipodepartamento',
				tipoprovincia : 'api/tipoprovincia/',
				tipodistrito : 'api/tipodistrito/',
			},
			tipodepartamento: [],
			tipoprovincia: [],
			tipodistrito: [],
			start: null,
            center: { lat: 	-12.046374, lng: -77.042793 },
            currentPlace: null,
			latitud_ubicacion: null,
			longitud_ubicacion: null
        }
	},
	mounted() {
		this.geolocate();
		axios.get(this.publicPath+this.links.tiposedes)
		.then((response) => {
			this.tiposedes=response.data.data;
		});
		axios.get(this.publicPath+this.links.tipocargos)
		.then((response) => {
			this.tipocargos=response.data.data;
		});
		axios.get(this.publicPath+this.links.tipofamiliar)
		.then((response) => {
			this.tipofamiliar=response.data.data;
		});
		axios.get(this.publicPath+this.links.tipogrados)
		.then((response) => {
			this.tipogrados=response.data.data;
		});
		axios.get(this.publicPath+this.links.tipodepartamento)
		.then((response) => {
			this.tipodepartamento=response.data.data;
		});
	},
    methods: {
		clicked (e) {
			this.latitud_ubicacion = e.latLng.lat();
			this.longitud_ubicacion = e.latLng.lng();
			this.start = {
			latLng: e.latLng
			}
		},
		setPlace(place) {
			this.currentPlace = place;
		},
		geolocate() {
			navigator.geolocation.getCurrentPosition(position => {
				this.center = {
					lat: position.coords.latitude,
					lng: position.coords.longitude
				};
			});
		},
		modalgeo(){
			$("#modalGeo").modal("show");
			//geolocalizar();
		},
		geolocalizar(){
			/*
				var myOptions = {
				center: new google.maps.LatLng(-12.04318, -77.02824),
				zoom: 12,
				mapTypeId: google.maps.MapTypeId.ROADMAP,
				};
				geocoder = new google.maps.Geocoder();
				var map = new google.maps.Map(
				document.getElementById("map_canvas"),
				myOptions
				);
				google.maps.event.addListener(map, "click", function (event) {
				placeMarker(event.latLng);
				});
				var marker;
				function placeMarker(location) {
					if (marker) {
						marker.setPosition(location);
					} else {
						marker = new google.maps.Marker({
						position: location,
						map: map,
						});
					}
					document.getElementById("latitud_result").value = location.lat();
					document.getElementById("longitud_result").value = location.lng();
					getAddress(location);
				}

				function getAddress(latLng) {
					geocoder.geocode({ latLng: latLng }, function (results, status) {
						if (status == google.maps.GeocoderStatus.OK) {
						if (results[0]) {
							document.getElementById("direccion_result").value =
							results[0].formatted_address;
						} else {
							document.getElementById("direccion_result").value = "No results";
						}
						} else {
						document.getElementById("direccion_result").value = status;
						}
					});
				}
		*/
		},
		informar(nombres,pat,mat,unidad,codigounidad,cip){
			this.informar_unidad.agente = nombres+" "+pat+" "+mat;
			this.informar_unidad.unidad = unidad;
			this.informar_unidad.codigounidad = codigounidad;
			this.informar_unidad.cip = cip;
			$('#modal-informar').modal('show');
		},
		registrarinforme(){
			let formData = new FormData();
			formData.append('cip', this.informar_unidad.cip);
			formData.append('unidad', this.informar_unidad.codigounidad);
			formData.append('descripcion', this.informar_unidad.descripcion);
			axios.post(this.publicPath+this.links.registrarinforme,formData, this.configuracion)
                .then(res =>{
					this.Actualizado_ok();
							$('#modal-informar').modal('hide');
							this.informar_unidad.agente = "";
							this.informar_unidad.unidad = "";
							this.informar_unidad.codigounidad = null;
							this.informar_unidad.cip = null;
							this.informar_unidad.descripcion = null;
                }).catch(error => {
					this.Actualizado_error();
            });
		
		},
		buscar() {
			this.cargando = false;
			Vue.swal({
                title: 'Esta consulta será auditada',
                text: "Recuerda solo registrar al personal policial que trabaja en tu unidad",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Buscar!'
            }).then((result) => {
                if (result.isConfirmed) {
				this.encontrado=0;
				this.personal_ocupado=[];
				if(this.personal_cip != 0 && this.personal_cip.length > 5 && this.personal_cip.length < 15 && this.documento_cambio.length > 5){
					let formData = new FormData();
					formData.append('cip', this.personal_cip);
					formData.append('documento_cambio', this.documento_cambio);
					axios.post(`${this.publicPath+this.links.consulta}`,formData,this.configuracion)
					.then(response => {
						if(response.status == 200){
							this.encontrado=response.data.res;
							if(this.encontrado == 1 ){
								this.personal_ocupado=response.data.data;
							}else if(this.encontrado == 2){
								this.personal_encontrado.cip = this.personal_cip ;
								this.personal_encontrado.dni = parseInt(response.data.data.dni) ;
								this.personal_encontrado.gradoid = parseInt(response.data.data.numerogrado) ;
								this.personal_encontrado.nombres = response.data.data.nombres ;
								this.personal_encontrado.paterno = response.data.data.paterno ;
								this.personal_encontrado.materno = response.data.data.materno ;
								this.personal_encontrado.grado = response.data.data.grado ;
								this.personal_encontrado.codofin = response.data.data.codofin;
								this.personal_encontrado.sexo = response.data.data.sexo;
								this.personal_encontrado.sangre = response.data.data.tiposangre;
								this.personal_encontrado.fecha_ingreso = response.data.data.MASPE_FIESCU;
								this.personal_encontrado.fecha_egreso = response.data.data.MASPE_FEGRES;
								this.personal_encontrado.fecha_nacimiento = response.data.data.MASPE_FNACIM;
							}else if(this.encontrado == 4){
								this.personal_encontrado.cip = this.personal_cip ;
								this.personal_encontrado.dni = parseInt(response.data.data.dni) ;
								this.personal_encontrado.gradoid = parseInt(response.data.data.tabgrado) ;
								this.personal_encontrado.nombres = response.data.data.nombres ;
								this.personal_encontrado.paterno = response.data.data.ape_paterno ;
								this.personal_encontrado.materno = response.data.data.ape_materno ;
								this.personal_encontrado.grado = response.data.data.grado ;
								this.personal_encontrado.codofin = response.data.data.codofin;
								this.personal_encontrado.sexo = response.data.data.sexo;
								this.personal_encontrado.sangre = response.data.data.grupo_sanguineo;
								this.personal_encontrado.fecha_ingreso = response.data.data.ingreso_esc;
								this.personal_encontrado.fecha_egreso = response.data.data.egreso_esc;
								this.personal_encontrado.fecha_nacimiento = response.data.data.fecha_nac;
							}
						}else{
							this.encontrado=3;
						}
					});
				}else{
					this.Actualizado_error();
				}
			} else {
                    Vue.swal(
                        'Accion Cancelada!',
                        'La acción fue cancelada',
                        'warning'
                    )
                }
            })
			
        },
		previewImage(e) {
			this.imagen.imagedata = '';
			let file = e.target.files[0];
			this.imagen.imagedata = file;
            this.fileName = file.name;
            this.fileSize = file.size;
            this.fileType = file.type;
			var File_Type = this.fileType;
            if (File_Type == "image/png" || File_Type == "image/jpeg" || File_Type == "image/jpg"  ) {
						var reader = new FileReader();
						reader.onload = (e) => {
							this.imagen.imagemini = e.target.result;                    
						}
						reader.readAsDataURL(file);
			}else{
				this.ImagenIncorrecta();
				this.imagen.imagedata = '';
			}
           
        },
		agregar(){
			this.cargando = true;
			let formData = new FormData();
			if(this.imagen.imagedata != ''){
				formData.append('imagen', this.imagen.imagedata);
			}
			// checks
			for (var i = 0; i < this.checkedNames.length; i++) {
                    formData.append(`check_${this.checkedNames[i]}`, "SI");
            }
			//profesiones
			formData.append('tieneprofesiones', this.tieneprofesiones);
			formData.append('total_profesiones', this.total_profesiones);
			for (let i = 0; i < this.detalles_profesiones.length; i++) {
				formData.append(`profesiones_nombre_[${i}]`, this.detalles_profesiones[i].nombre);
            }
			//alergias
			formData.append('tienealergias', this.tienealergias);
			formData.append('total_alergias', this.total_alergias);
			for (let i = 0; i < this.detalles_lasalergias.length; i++) {
				formData.append(`alergias_nombre_[${i}]`, this.detalles_lasalergias[i].nombre);
            }
			//enfermedades
			formData.append('tieneenfermedadcronica', this.tieneenfermedadcronica);
			formData.append('total_enfermedades', this.total_enfermedades);
			for (let i = 0; i < this.detalles_enfermedadescronicas.length; i++) {
				formData.append(`enfermedad_nombre_[${i}]`, this.detalles_enfermedadescronicas[i].nombre);
            }
			//armamento
			formData.append('tieneArmamento', this.tieneArmamento);
			formData.append('totalarmas_particulares', this.totalarmas_particulares);
			formData.append('totalarmas_delestado', this.totalarmas_delestado);
			for (let i = 0; i < this.detallesarmamento_particular.length; i++) {
				formData.append(`particular_marca_[${i}]`, this.detallesarmamento_particular[i].marca);
				formData.append(`particular_tipo_[${i}]`, this.detallesarmamento_particular[i].tipo);
				formData.append(`particular_cal_[${i}]`, this.detallesarmamento_particular[i].cal);
				formData.append(`particular_serie_[${i}]`, this.detallesarmamento_particular[i].serie);
				formData.append(`particular_licencia_[${i}]`, this.detallesarmamento_particular[i].licencia);
				formData.append(`particular_caf_[${i}]`, this.detallesarmamento_particular[i].caf);
            }
			for (let i = 0; i < this.detallesarmamento_estado.length; i++) {
				formData.append(`estado_marca_[${i}]`, this.detallesarmamento_estado[i].marca);
				formData.append(`estado_tipo_[${i}]`, this.detallesarmamento_estado[i].tipo);
				formData.append(`estado_cal_[${i}]`, this.detallesarmamento_estado[i].cal);
				formData.append(`estado_serie_[${i}]`, this.detallesarmamento_estado[i].serie);
				formData.append(`estado_licencia_[${i}]`, this.detallesarmamento_estado[i].licencia);
				formData.append(`estado_caf_[${i}]`, this.detallesarmamento_estado[i].caf);
            }
			//licencia
			formData.append('tienelicencia', this.tienelicencia);
			formData.append('numerolicencia', this.numerolicencia);
			formData.append('categorialicencia', this.categorialicencia);
			formData.append('fechavenccelicencia', this.fechavenccelicencia);
			//fisico
			formData.append('talla', this.detallesfisicos.talla);
			formData.append('peso', this.detallesfisicos.peso);
			// formData.append('sangre', this.detallesfisicos.sangre);
			formData.append('calzado', this.detallesfisicos.calzado);
			formData.append('gorra', this.detallesfisicos.gorra);
			formData.append('camisa', this.detallesfisicos.camisa);
			formData.append('chompa', this.detallesfisicos.chompa);
			formData.append('pantalon', this.detallesfisicos.pantalon);
			formData.append('casaca', this.detallesfisicos.casaca);
			//redes sociales
			formData.append('facebook', this.detallesRedesSociales.facebook);
			formData.append('instagram', this.detallesRedesSociales.instagram);
			formData.append('tiktok', this.detallesRedesSociales.tiktok);
			formData.append('twitter', this.detallesRedesSociales.twitter);
			//transito
			formData.append('departamento', this.detallesTransito.departamento);
			formData.append('provincia', this.detallesTransito.provincia);
			formData.append('distrito', this.detallesTransito.distrito);
			formData.append('domicilio', this.detallesTransito.domicilio);
			formData.append('comisaria', this.detallesTransito.comisaria);
			formData.append('latitud_ubicacion', this.latitud_ubicacion);
			formData.append('longitud_ubicacion', this.longitud_ubicacion);
			//estadocivil
			formData.append('estadocivil', this.detalleestadocivil);
			// de contacto
			formData.append('numeropersonal', this.numeropersonal);
			formData.append('numeroasignado', this.numeroasignado);		
			formData.append('correopersonal', this.correopersonal);
			formData.append('correoinstitucional', this.correoinstitucional);
			formData.append('telefonopersonal', this.telefonopersonal);
			formData.append('telefonoasignado', this.telefonoasignado);
			//emergencia
			formData.append('nuevotipofamiliar', this.nuevotipofamiliar);
			formData.append('nuevotelefonofamiliar', this.nuevotelefonofamiliar);
			formData.append('nuevonombrefamiliar', this.nuevonombrefamiliar);
			// personal
			formData.append('cip', this.personal_encontrado.cip);
			formData.append('dni', this.personal_encontrado.dni);
			formData.append('documento_cambio', this.documento_cambio);
			formData.append('fecha_cambio',this.fecha_cambio);
			formData.append('grado', this.personal_encontrado.grado);
			formData.append('materno', this.personal_encontrado.materno);
			formData.append('paterno', this.personal_encontrado.paterno);
			formData.append('nombres', this.personal_encontrado.nombres);
			formData.append('numerogrado', this.personal_encontrado.gradoid);
			formData.append('nuevasede', this.personal_encontrado.sede);
			formData.append('nuevocargo', this.personal_encontrado.cargo);
			formData.append('codofin', this.personal_encontrado.codofin);
			formData.append('sexo', this.personal_encontrado.sexo);
			formData.append('sangre', this.personal_encontrado.sangre);
			formData.append('fecha_ingreso', this.personal_encontrado.fecha_ingreso);
			formData.append('fecha_egreso', this.personal_encontrado.fecha_egreso);
			formData.append('fecha_nacimiento', this.personal_encontrado.fecha_nacimiento);
			formData.append('departamento', this.personal_encontrado.departamento);
			formData.append('provincia', this.personal_encontrado.provincia);
			formData.append('distrito', this.personal_encontrado.distrito);
			axios.post(this.publicPath+this.links.registrar,formData, this.configuracion)
                .then(res =>{
					this.cargando = false;
					if(res.data.respuesta == true){
						this.limpiar_formulario();
						this.Actualizado_ok();
					}else{
						this.Actualizado_error();
					}
                }).catch(error => {
					this.Actualizado_error();
					this.cargando = false;
            });
			
		},
		validateAsyncDatosPrincipales:function() {
          return new Promise((resolve, reject) => {
            setTimeout(() => {
			//if(this.imagen.imagedata == '' || this.nuevasede == 0 || this.nuevocargo == 0){
              if( this.personal_encontrado.sede == null || this.personal_encontrado.cargo == null || this.personal_encontrado.gradoid == null || this.imagen.imagedata == '' ){
				  	this.ErroOne = true;
                  	reject('This is a custom validation error message. Click next again to get rid of the validation')
              }else{
			   		resolve(true)
			   		this.ErroOne = false;
              }   
            }, 1000)
          })
		},
		obtener_provincia_nacimiento(){
			this.tipoprovincia= [];
			this.tipodistrito= [];
			this.personal_encontrado.provincia = 0;
			this.personal_encontrado.distrito = 0;
			axios.get(this.publicPath+this.links.tipoprovincia+this.personal_encontrado.departamento)
			.then((response) => {
				this.tipoprovincia=response.data.data;
			});
		},
		obtener_distrito_nacimiento(){
			this.tipodistrito= [];
			axios.get(this.publicPath+this.links.tipodistrito+this.personal_encontrado.provincia)
			.then((response) => {
				this.tipodistrito=response.data.data;
			});
		},
		obtener_provincia(){
			this.tipoprovincia= [];
			this.tipodistrito= [];
			this.detallesTransito.provincia = 0;
			this.detallesTransito.distrito = 0;
			axios.get(this.publicPath+this.links.tipoprovincia+this.detallesTransito.departamento)
			.then((response) => {
				this.tipoprovincia=response.data.data;
			});
		},
		obtener_distrito(){
			this.tipodistrito= [];
			axios.get(this.publicPath+this.links.tipodistrito+this.detallesTransito.provincia)
			.then((response) => {
				this.tipodistrito=response.data.data;
			});
		},
		Actualizado_ok(){
			Vue.swal({
					icon: 'success',
					title: 'Correcto...',
					text: `Los datos ingresados son correctos! ${this.personal_encontrado.nombres} ${this.personal_encontrado.paterno} ${this.personal_encontrado.materno}`,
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
		ImagenIncorrecta(){
			Vue.swal({
					icon: 'error',
					title: 'La imagen no es compatible...',
					text: 'El archivo no es válido!',
					footer: '<a href>Si tienes algún problema comunicate con área de desarrollo</a>'
			});
		},
		no_hay_licencia(){
			if(this.tienelicencia == "NO" || this.tienelicencia == ""){
				this.numerolicencia = "";
				this.categorialicencia = "";
				this.fechavenccelicencia = "";
			}
		},
		crear_detalles_armas_particulares() {
			this.detallesarmamento_particular = [];
            if (this.totalarmas_particulares > 0) {
				 for (let i = 0; i < this.totalarmas_particulares; i++) {
					  	this.detallesarmamento_particular.push({
							marca: "SIN MARCA",
							tipo: "SIN TIPO",
							cal: "SIN CALIBRE",
							serie:  "SIN SERIE",
							licencia:  "SIN LICENCIA",
							caf:  "SIN CAF",
						});
            	}
            }
        },
		crear_detalles_armas_estado() {
			this.detallesarmamento_estado = [];
            if (this.totalarmas_delestado > 0) {
				 for (let i = 0; i < this.totalarmas_delestado; i++) {
					  	this.detallesarmamento_estado.push({
							marca: "SIN MARCA",
							tipo: "SIN TIPO",
							cal: "SIN CALIBRE",
							serie:  "SIN SERIE",
							licencia:  "SIN LICENCIA",
							caf:  "SIN CAF",
						});
            	}
            }
        },
		no_hay_armamento(){
			if(this.tieneArmamento == "NO" || this.tieneArmamento == ""){
				this.detallesarmamento_particular = [];
				this.detallesarmamento_estado = [];
				this.totalarmas_delestado = 0;
				this.totalarmas_particulares = 0;
			}
		},
		crear_detalles_profesiones() {
			this.detalles_profesiones = [];
            if (this.total_profesiones > 0) {
				 for (let i = 0; i < this.total_profesiones; i++) {
					  	this.detalles_profesiones.push({
							nombre: "",
						});
            	}
            }
        },
		no_hay_profesiones(){
			if(this.tieneprofesiones == "NO" || this.tieneprofesiones == ""){
				this.detalles_profesiones = [];
				this.total_profesiones = 0;
			}
		},
		crear_detalles_alergias() {
			this.detalles_lasalergias = [];
            if (this.total_alergias > 0) {
				 for (let i = 0; i < this.total_alergias; i++) {
					  	this.detalles_lasalergias.push({
							nombre: "",
						});
            	}
            }
        },
		no_hay_alergias(){
			if(this.tienealergias == "NO" || this.tienealergias == ""){
				this.detalles_lasalergias = [];
				this.total_alergias = 0;
			}
		},
		crear_detalles_enfermedades() {
			this.detalles_enfermedadescronicas = [];
            if (this.total_enfermedades > 0) {
				 for (let i = 0; i < this.total_enfermedades; i++) {
					  	this.detalles_enfermedadescronicas.push({
							nombre: "",
						});
            	}
            }
        },
		no_hay_enfermedades(){
			if(this.tieneenfermedadcronica == "NO" || this.tieneenfermedadcronica == ""){
				this.detalles_enfermedadescronicas = [];
				this.total_enfermedades = 0;
			}
		},
		limpiar_formulario(){
			this.personal_encontrado.codofin = 0;
			this.personal_encontrado.sexo = "SIN DEFINIR";
			this.personal_encontrado.sangre = "";
			this.personal_encontrado.fecha_ingreso = "";
			this.personal_encontrado.fecha_egreso = "";
			this.personal_encontrado.fecha_nacimiento = "";
			this.personal_encontrado.cip = 0;
			this.personal_encontrado.dni = 0;
			this.personal_encontrado.materno = "";
			this.personal_encontrado.paterno = "";
			this.personal_encontrado.nombres = "";
			this.personal_encontrado.gradoid = 0;
			this.personal_encontrado.sede = 0;
			this.personal_encontrado.cargo = 0;
			this.imagen.imagedata = '';
			this.imagen.imagemini = '';
			this.encontrado = 0;
			this.personal_cip = 0;
			this.nuevasede = 0;
			this.nuevocargo = 0;

			this.telefonopersonal= 0;
			this.telefonoasignado= 0;
			this.numeropersonal= 0;
			this.numeroasignado= 0;
			this.nuevotipofamiliar= 0;
			this.nuevotelefonofamiliar= 0;
			this.nuevonombrefamiliar= '';
			this.correopersonal= '';
			this.correoinstitucional= '';
			//estadocivil
			this.detalleestadocivil = "SOLTERO(A) CON CONVIVIENTE";
			//licencia
			this.tienelicencia= "NO";
			this.numerolicencia= "";
			this.categorialicencia= "";
			this.fechavenccelicencia= "";
			//profesiones
			this.tieneprofesiones= "NO";
			this.total_profesiones= 0;
			this.detalles_profesiones= [];
			//alergias
			this.tienealergias= "NO";
			this.total_alergias= 0;
			this.detalles_lasalergias= [];
			//enfermedades
			this.tieneenfermedadcronica= "NO";
			this.total_enfermedades= 0;
			this.detalles_enfermedadescronicas= [];
			//armamento
			this.tieneArmamento= "NO";
			this.totalarmas_particulares= 0;
			this.totalarmas_delestado= 0;
			this.detallesarmamento_particular= [];
			this.detallesarmamento_estado= [];
			this.detallesfisicos= {
				talla:"",
				peso:"",
				sangre:"",
				calzado:"",
				gorra:"",
				camisa:"",
				chompa:"",
				pantalon:"",
				casaca:""
			};
			this.detallesRedesSociales= {
				facebook:"NO TENGO FACEBOOK",
				instagram:"NO TENGO INSTAGRAM",
				tiktok:"NO TENGO TIKTOK",
				twitter:"NO TENGO TWITTER",
			};
			this.detallesTransito= {
				departamento:0,
				provincia:0,
				distrito:0,
				domicilio:"DOMICILIO S/N",
				comisaria:"COMISARIA S/N"
			};
			
		}
		
    }
}
</script>

<style lang="scss" scoped>

 input[type="date"]::-webkit-calendar-picker-indicator {
        background: transparent;
        bottom: 0;
        color: transparent;
        cursor: pointer;
        height: auto;
        left: 0;
        position: absolute;
        right: 0;
        top: 0;
        width: auto;
}
/* ::-webkit-calendar-picker-indicator {
    filter: invert(1);
} */
</style>