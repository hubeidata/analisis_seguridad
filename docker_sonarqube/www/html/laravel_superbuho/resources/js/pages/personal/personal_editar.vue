<template>
  <div>
      <div class="content-header">
        <div class="d-flex align-items-center">
          <div class="mr-auto">
            <div class="d-inline-block align-items-center">
                <router-link :to="{name:'secretario_personal_personal'}"> 
                <button class="waves-effect waves-light btn btn-social-icon btn-dropbox"><i class="fa fa-mail-reply"></i> Regresar</button>
                </router-link>
            </div>
          </div>
        </div>
		  </div>
      <div class="row">
				<div class="box">
					  <div class="box-header">
            <h1 class="mb-0 font-weight-500" >EDITAR PERSONAL</h1>
					  </div>
				    <div class="box-body" v-if="permiso == 1">
                <div class="row">
                  <div class="col-md-6 col-12">
                      <div class="box box-outline-primary">
                        <div class="box-header with-border">
                          <h4 class="box-title"><strong>CONFIGURACIÓN ACTUAL</strong></h4>
                        </div>
                        <div class="box-body">
                          <table class="table no-margin">
                            <thead>
                            <tr>
                              <th>Tipo de Dato</th>
                              <th>Descripción</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                              <td>
                              <a class="text-warning hover-warning">CIP</a>
                              </td>
                              <td><span class="text-success"> {{confi_actual.cip}}</span></td>
                            </tr>
                            <tr>
                              <td>
                              <a class="text-warning hover-warning">DNI</a>
                              </td>
                              <td><span class="text-success"> {{confi_actual.dni}}</span></td>
                            </tr>
                            <tr>
                              <td>
                              <a class="text-warning hover-warning">GRADO</a>
                              </td>
                              <td><span class="text-success"> {{grado}}</span></td>
                            </tr>
                            <tr>
                              <td>
                              <a class="text-warning hover-warning">NOMBRES</a>
                              </td>
                              <td><span class="text-success"> {{nombres}}</span></td>
                            </tr>
                            <tr>
                              <td>
                              <a class="text-warning hover-warning">PATERNO</a>
                              </td>
                              <td><span class="text-success"> {{paterno}}</span></td>
                            </tr>
                            <tr>
                              <td>
                              <a class="text-warning hover-warning">MATERNO</a>
                              </td>
                              <td><span class="text-success"> {{materno}}</span></td>
                            </tr>
                            <tr>
                              <td>
                              <a class="text-warning hover-warning">CARGO</a>
                              </td>
                              <td><span class="text-success"> {{cargo}}</span></td>
                            </tr>
                            
                            <tr>
                              <td>
                              <a class="text-warning hover-warning">SEDE</a>
                              </td>
                              <td><span class="text-success"> {{sede}}</span></td>
                            </tr>
                            <tr>
                              <td>
                              <a class="text-warning hover-warning">Grupo</a>
                              </td>
                              <td><span class="text-success"> No disponible</span></td>
                            </tr>
                            <tr>
                              <td>
                              <a class="text-warning hover-warning">CONTACTO EMERGENCIA</a>
                              </td>
                              <td><span class="text-success">{{nuevonombrefamiliar}} {{nuevotelefonofamiliar}}</span></td>
                            </tr>
                            <tr>
                            <tr>
                              <td>
                              <a class="text-warning hover-warning">FECHA REGISTRO</a>
                              </td>
                              <td><span class="text-success"> {{confi_actual.fecha_reg}}</span></td>
                            </tr>
                            <tr>
                              <td>
                              <a class="text-warning hover-warning">USUARIO REGISTRO</a>
                              </td>
                              <td><span class="text-success"> {{confi_actual.user_reg}}</span></td>
                            </tr>
                          </tbody>
                          </table>
                        </div>
                      </div>
                      <div class="box box-outline-primary">
                        <div class="box-header with-border">
                          <h4 class="box-title"><strong>FAMILIARES</strong></h4>
                        </div>
                        <div class="box-body">
                          <table class="table no-margin">
                              <thead class="text-center">
                                <tr>
                                  <th class="text-warning hover-warning">PARENTESCO</th>
                                  <th class="text-warning hover-warning">NOMBRES Y APELLIDOS</th>
                                  <th class="text-warning hover-warning">DOCUMENTO</th>
                                </tr>
                              </thead>
                              <tbody v-for="(datareg, indexreg) in familia_efectivo" :key="indexreg">
                                  <tr>
                                    <td>
                                        <div class="mt-5 pl-5 text-success"><em>{{datareg.descripcion_tipo}}</em></div>
                                    </td>
                                    <td> 
                                        <div class="mt-5 pl-5 text-success" ><em>{{datareg.nombres}}<br>{{datareg.apellido_paterno}}<br>{{datareg.apellido_materno}}</em></div>
                                    </td>
                                    <td>
                                        <div class="mt-5 pl-5 text-success"><em>{{datareg.dni}}</em><br>{{datareg.nacionalidad}}</div>
                                    </td>
                                  </tr>
                              </tbody>
                          </table>
                        </div>
                      </div>
                      <div class="box box-outline-primary">
                        <div class="box-header with-border">
                          <h4 class="box-title"><strong>DOMICILIO DE TRANSITO</strong></h4>
                        </div>
                        <div class="box-body">
                          <table class="table no-margin">
                              <thead class="text-center">
                                <tr>
                                  <th class="text-warning hover-warning">DIRECCION</th>
                                  <th class="text-warning hover-warning">COMISARIA</th>
                                  <th class="text-warning hover-warning">ACCIONES</th>
                                </tr>
                              </thead>
                              <tbody v-for="(datareg, indexreg) in domicilio_efectivo" :key="indexreg">
                                  <tr>
                                    <td>
                                        <div class="mt-5 pl-5 text-success"><em>{{datareg.domicilio}}</em></div>
                                    </td>
                                    <td> 
                                        <div class="mt-5 pl-5 text-success" ><em>{{datareg.comisaria_descripcion}}</em></div>
                                    </td>
                                    <td>
                                        <a v-if="datareg.latitud != ''" v-on:click="geolocalizar_agente(datareg.latitud,datareg.longitud)" class="btn btn-rounded btn-primary">GEOLOCALIZAR</a>
                                        <a v-if="datareg.estado == 1" v-on:click="EliminarDomicilioTransito(indexreg,datareg.domicilio,datareg.latitud,datareg.longitud,datareg.fecha_reg)" class="btn btn-rounded btn-danger">ELIMINAR</a>
                                    </td>
                                  </tr>
                              </tbody>
                          </table>
                        </div>
                      </div>
                      <div class="box box-outline-primary">
                        <div class="box-header with-border">
                          <h4 class="box-title"><strong>PERSONAL ARMAMENTO</strong></h4>
                        </div>
                        <div class="box-body">
                          <table class="table no-margin">
                              <thead class="text-center">
                                <tr>
                                  <th class="text-warning hover-warning">PROCEDENCIA</th>
                                  <th class="text-warning hover-warning">DETALLES</th>
                                  <th class="text-warning hover-warning">ACCIONES</th>
                                </tr>
                              </thead>
                              <tbody v-for="(datareg, indexreg) in armamento_efectivo" :key="indexreg">
                                  <tr>
                                    <td>
                                        <div class="mt-5 pl-5 text-success"><em>{{datareg.procedencia}}</em></div>
                                    </td>
                                    <td> 
                                        <div class="mt-5 pl-5 text-success" ><em>cal : {{datareg.tipo}}<br>serie : {{datareg.serie}}<br>licencia : {{datareg.licencia}}</em></div>
                                    </td>
                                    <td>
                                       <a v-if="datareg.estado == 1" v-on:click="EliminarArmamento(indexreg,datareg.procedencia,datareg.serie,datareg.licencia,datareg.fecha_reg)" class="btn btn-rounded btn-danger">ELIMINAR</a>
                                    </td>
                                  </tr>
                              </tbody>
                          </table>
                        </div>
                      </div>
                      <div class="box box-outline-primary">
                        <div class="box-header with-border">
                          <h4 class="box-title"><strong>PROFESIONES</strong></h4>
                        </div>
                        <div class="box-body">
                          <table class="table no-margin">
                              <thead class="text-center">
                                <tr>
                                  <th class="text-warning hover-warning">PROFESION</th>
                                  <th class="text-warning hover-warning">REGISTRO</th>
                                  <th class="text-warning hover-warning">ACCIONES</th>
                                </tr>
                              </thead>
                              <tbody v-for="(datareg, indexreg) in profesiones_efectivo" :key="indexreg">
                                  <tr>
                                    <td>
                                        <div class="mt-5 pl-5 text-success"><em>{{datareg.nombre}}</em></div>
                                    </td>
                                    <td>
                                        <div class="mt-5 pl-5 text-success"><em>{{datareg.fecha_reg}}</em></div>
                                    </td>
                                    <td>
                                        <a v-if="datareg.estado == 1" v-on:click="EliminarProfesiones(indexreg,datareg.nombre,datareg.fecha_reg)" class="btn btn-rounded btn-danger">ELIMINAR</a>
                                    </td>
                                  </tr>
                              </tbody>
                          </table>
                        </div>
                      </div>
                      <div class="box box-outline-primary">
                        <div class="box-header with-border">
                          <h4 class="box-title"><strong>ENFERMEDADES</strong></h4>
                        </div>
                        <div class="box-body">
                          <table class="table no-margin">
                              <thead class="text-center">
                                <tr>
                                  <th class="text-warning hover-warning">ENFERMEDAD</th>
                                  <th class="text-warning hover-warning">REGISTRO</th>
                                  <th class="text-warning hover-warning">ACCIONES</th>
                                </tr>
                              </thead>
                              <tbody v-for="(datareg, indexreg) in enfermedades_efectivo" :key="indexreg">
                                  <tr>
                                    <td>
                                        <div class="mt-5 pl-5 text-success"><em>{{datareg.nombre}}</em></div>
                                    </td>
                                    <td>
                                        <div class="mt-5 pl-5 text-success"><em>{{datareg.fecha_reg}}</em></div>
                                    </td>
                                    <td>
                                      <a v-if="datareg.estado == 1" v-on:click="EliminarEnfermedades(indexreg,datareg.nombre,datareg.fecha_reg)" class="btn btn-rounded btn-danger">ELIMINAR</a>
                                    </td>
                                  </tr>
                              </tbody>
                          </table>
                        </div>
                      </div>
                      <div class="box box-outline-primary">
                        <div class="box-header with-border">
                          <h4 class="box-title"><strong>ALERGIAS</strong></h4>
                        </div>
                        <div class="box-body">
                          <table class="table no-margin">
                              <thead class="text-center">
                                <tr>
                                  <th class="text-warning hover-warning">ALERGIA</th>
                                  <th class="text-warning hover-warning">REGISTRO</th>
                                  <th class="text-warning hover-warning">ACCIONES</th>
                                </tr>
                              </thead>
                              <tbody v-for="(datareg, indexreg) in alergias_efectivo" :key="indexreg">
                                  <tr>
                                    <td>
                                        <div class="mt-5 pl-5 text-success"><em>{{datareg.nombre}}</em></div>
                                    </td>
                                    <td>
                                        <div class="mt-5 pl-5 text-success"><em>{{datareg.fecha_reg}}</em></div>
                                    </td>
                                    <td>
                                        <a v-if="datareg.estado == 1" v-on:click="EliminarAlergias(indexreg,datareg.nombre,datareg.fecha_reg)" class="btn btn-rounded btn-danger">ELIMINAR</a>
                                    </td>
                                  </tr>
                              </tbody>
                          </table>
                        </div>
                      </div>
                  </div>
                  
                  <div class="col-md-6 col-12">
                      <div class="box box-outline-success">
                        <div class="box-header">
                          <h4 class="box-title"><strong>NUEVA CONFIGURACIÓN</strong></h4>
                          <p class="text-danger">La nueva configuración no aplica en partes creados, solo para nuevos partes</p>
                        </div>
                        <div class="box-body">
                          <h4 class="box-title text-info">DATOS PRINCIPALES</h4>
                          <div class="bg-brick-white">
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-3 col-form-label">Nuevo Grado:</label>
                              <div class="col-sm-5">
                                <select class="form-control" v-model="nuevogrado">
                                  <option v-for="(datos,indice) in tipogrados" :key="indice" :value="datos.id">
                                  {{datos.nombre}} || {{datos.nombrelargo}}
                                  </option>
                                </select>
                              </div>
                              <div class="col-sm-4">
                                <button type="button" class="btn btn-rounded btn-danger pull-right" v-on:click="EditarGrado()">Editar Grado</button>
                              </div>
                            </div>
                          </div>
                          <hr>
                          <div class="bg-brick-white">
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-3 col-form-label">Nombres:</label>
                              <div class="col-sm-9">
                                <input type="text" class="form-control" v-model="nombres">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-3 col-form-label">Apellido Paterno:</label>
                              <div class="col-sm-9">
                                <input type="text" class="form-control" v-model="paterno">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-3 col-form-label">Apellido Materno:</label>
                              <div class="col-sm-9">
                                <input type="text" class="form-control" v-model.trim="materno">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-8 col-form-label"></label>
                              <div class="col-sm-4">
                                <button type="button" class="btn btn-rounded btn-danger pull-right" v-on:click="EditarNombre()">Editar Nombre y Apellidos</button>
                              </div>
                            </div>
                          </div>
                          <hr>
                          <div class="bg-brick-white">
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-3 col-form-label">Nuevo Cargo:</label>
                              <div class="col-sm-5">
                                <select class="form-control" v-model="nuevocargo">
                                  <option v-for="(datos,indice) in tipocargos" :key="indice" :value="datos.id">
                                  {{datos.nombre}}
                                  </option>
                                </select>
                              </div>
                              <div class="col-sm-4">
                                <button type="button" class="btn btn-rounded btn-danger pull-right" v-on:click="EditarCargo()">Editar Cargo</button>
                              </div>
                            </div>
                          </div>
                          <hr>
                          <div class="bg-brick-white">
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-3 col-form-label">Nuevo Sede:</label>
                              <div class="col-sm-5">
                                <select class="form-control" v-model="nuevasede">
                                  <option v-for="(datos,indice) in tiposedes" :key="indice" :value="datos.id">
                                  {{datos.nombre}}
                                  </option>
                                </select>
                              </div>
                              <div class="col-sm-4">
                                <button type="button" class="btn btn-rounded btn-danger pull-right" v-on:click="EditarSede()">Editar Sede</button>
                              </div>
                            </div>
                          </div>
                          <hr>
                          <!-- sobre contacto -->
                          <section>
                            <h4 class="box-title text-info">DATOS DE CONTACTO</h4>
                            <div class="form-group row">
                              <label for="example-text-input" class="col-sm-2 col-form-label">Celular Personal</label>
                              <div class="col-sm-10">
                                <input class="form-control" type="number" v-model="detalles_contacto.numeropersonal">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-2 col-form-label">Celular Asignado</label>
                              <div class="col-sm-10">
                                <input class="form-control" type="number" v-model="detalles_contacto.numeroasignado">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-text-input" class="col-sm-2 col-form-label">Telefono Personal</label>
                              <div class="col-sm-10">
                                <input class="form-control" type="number" v-model="detalles_contacto.telefonopersonal">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-2 col-form-label">Telefono Asignado</label>
                              <div class="col-sm-10">
                                <input class="form-control" type="number" v-model="detalles_contacto.telefonoasignado">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-2 col-form-label">@Correo Personal</label>
                              <div class="col-sm-10">
                                <input class="form-control" type="email" v-model="detalles_contacto.correopersonal" required>
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-2 col-form-label">@Correo Institucional</label>
                              <div class="col-sm-10">
                                <input class="form-control" type="email" v-model="detalles_contacto.correoinstitucional">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-4 col-form-label"> </label>
                              <div class="col-sm-8">
                                  <button type="button" class="btn btn-rounded btn-danger pull-right" v-on:click="EditarDatosDeContacto()">Reemplazar Datos de Contacto</button>
                              </div>
                            </div>
                          </section>
                          <hr>
                          <!-- sobre fisico -->
                          <section>
                            <h4 class="box-title text-info">DETALLE FISICO</h4>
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
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-4 col-form-label">Grupo Sanguineo</label>
                              <div class="col-sm-8">
                                <input class="form-control" type="text" v-model.trim="detallesfisicos.sangre">
                              </div>
                            </div>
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
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-4 col-form-label"> </label>
                              <div class="col-sm-8">
                                  <button type="button" class="btn btn-rounded btn-danger pull-right" v-on:click="EditarDetallesFisicos()">Cambiar detalles fisicos</button>
                              </div>
                            </div>
                          </section>
                          <hr>
                          <!-- sobre redes sociales -->
                          <section>		
                            <h4 class="box-title text-info">DETALLE DE REDES SOCIALES</h4>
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
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-4 col-form-label"> </label>
                              <div class="col-sm-8">
                                  <button type="button" class="btn btn-rounded btn-danger pull-right" v-on:click="EditarRedesSociales()">Cambiar redes sociales</button>
                              </div>
                            </div>
                          </section>
                          <hr>
                          <!-- sobre otros datos -->
                          <section>
                            <h4 class="box-title text-info">OTROS DATOS</h4>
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
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-4 col-form-label"> </label>
                              <div class="col-sm-8">
                                  <button type="button" class="btn btn-rounded btn-danger pull-right" v-on:click="EditarChecknames()">Cambiar otros datos</button>
                              </div>
                            </div>
                          </section>
                          <hr>
                          <!-- estado civil -->
                          <section>
                            <h4 class="box-title text-info">DETALLE DEL ESTADO CIVIL</h4>
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-4 col-form-label">ESTADO CIVIL</label>
                              <div class="col-sm-8">
                                <v-select v-model="detalleestadocivil" :options="tipo_estado_civil" :reduce="tipo_estado_civil => tipo_estado_civil.id" label="descripcion" class="style-chooser"></v-select>
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-4 col-form-label"> </label>
                              <div class="col-sm-8">
                                  <button type="button" class="btn btn-rounded btn-danger pull-right" v-on:click="EditarEstadoCivil()">Cambiar estado civil</button>
                              </div>
                            </div>
                          </section>
                          <hr>
                           <!-- sobre contacto familiar -->
                          <section>
                            <h4 class="box-title text-danger">AGREGAR NUEVO CONTACTO DE EMERGENCIA</h4>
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
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-4 col-form-label"> </label>
                              <div class="col-sm-8">
                                  <button type="button" v-if="nuevotipofamiliar != 0" class="btn btn-rounded btn-danger pull-right" v-on:click="AgregarContactoEmergencia()">Agregar nuevo contacto</button>
                              </div>
                            </div>
                          </section>
                          <hr>
                          <!-- sobre transito -->
                          <section>
                            <h4 class="box-title text-danger">CAMBIAR DOMICILIO DE TRANSITO</h4>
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
                                <a class="btn btn-danger btn-block" v-if="latitud_ubicacion == null" type="text" v-on:click="modalgeo()" > Geolocalizar </a>
                                <a class="btn btn-success btn-block"  v-if="longitud_ubicacion != null" type="text" v-on:click="modalgeo()" > Geolocalizar </a>
                                <br>
                                <p class="text-danger" v-if="latitud_ubicacion == null"> Todavia no geolocalizaste tu direccion en google maps </p>
                                <p class="text-success" v-if="longitud_ubicacion != null"> gracias por geolocalizar tu direccion en google maps </p>
                              </div>
                            </div> 
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-4 col-form-label">Direccion Domiciliaria</label>
                              <div class="col-sm-8">
                                <input class="form-control" type="text" v-model="detallesTransito.domicilio">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-4 col-form-label">Comisaria / Jurisdiccion policial</label>
                              <div class="col-sm-8">
                                <input class="form-control" type="text" v-model="detallesTransito.comisaria">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-4 col-form-label"> </label>
                              <div class="col-sm-8">
                                  <button type="button" v-if="detallesTransito.distrito != 0" class="btn btn-rounded btn-danger pull-right" v-on:click="AgregarDomicilioTransito()">Agregar nuevo domicilio</button>
                              </div>
                            </div>
                            
                          </section>
                          <hr>
                          <!-- licencia conducir-->
                          <section>
                            <h4 class="box-title text-danger">AGREGAR LICENCIA DE CONDUCTOR "CARROS"</h4>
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
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-4 col-form-label"> </label>
                              <div class="col-sm-8">
                                  <button type="button" v-if="numerolicencia != '' && categorialicencia != '' && fechavenccelicencia != ''" class="btn btn-rounded btn-danger pull-right" v-on:click="AgregarLicenciaConducir()">Cambiar licencia de conducir</button>
                              </div>
                            </div>
                          </section>
                          <hr>
                          <!-- Armamento -->
                          <section>
                            <h4 class="box-title text-danger">AGREGAR ARMAMENTO</h4>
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
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-4 col-form-label"> </label>
                              <div class="col-sm-8">
                                  <button type="button" v-if="this.detallesarmamento_particular.length != 0 || this.detallesarmamento_estado.length != 0" class="btn btn-rounded btn-danger pull-right" v-on:click="AgregarArmamento()">Agregar armamento</button>
                              </div>
                            </div>
                          </section>
                          <hr>
                          <!-- profesiones -->
                          <section>
                            <h4 class="box-title text-danger">AGREGAR PROFESIONES</h4>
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
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-4 col-form-label"> </label>
                              <div class="col-sm-8">
                                  <button type="button" v-if="this.detalles_profesiones.length != 0" class="btn btn-rounded btn-danger pull-right" v-on:click="AgregarProfesiones()">Agregar profesiones</button>
                              </div>
                            </div>
                          </section>
                          <hr>
                          <!-- enfermedades cronicas -->
                          <section>
                            <h4 class="box-title text-danger">AGREGAR ENFERMEDADES CRONICAS</h4>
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
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-4 col-form-label"> </label>
                              <div class="col-sm-8">
                                  <button type="button" v-if="this.detalles_enfermedadescronicas.length != 0 || this.total_enfermedades != 0" class="btn btn-rounded btn-danger pull-right" v-on:click="AgregarEnfermedadesCronicas()">Agregar enfermedades cronicas</button>
                              </div>
                            </div>
                          </section>
                          <hr>
                          <!-- alergias y medicamento -->
                          <section>
                            <h4 class="box-title text-danger">AGREGAR ALERGIAS A MEDICAMENTO Y ALIMENTOS</h4>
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
                            <div class="form-group row">
                              <label for="example-search-input" class="col-sm-4 col-form-label"> </label>
                              <div class="col-sm-8">
                                  <button type="button" v-if="this.detalles_lasalergias.length != 0 || this.total_alergias != 0" class="btn btn-rounded btn-danger pull-right" v-on:click="AgregarAlergiasMedicamentosAlimentos()">Agregar Alergias</button>
                              </div>
                            </div>
                          </section>
                          <hr>
                        </div>
                      </div>
                  </div>
                </div>
					  </div>
            <div class="box-body" v-if="permiso == 2">
              No tienes permiso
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
  name : 'secretario_personal_editar',
  data () {
      return{
        detalles_contacto: {
          numeropersonal:0,
          numeroasignado:0,
          telefonopersonal:0,
          telefonoasignado:0,
          correopersonal:'@gmail.com',
          correoinstitucional:'@policia.gob.pe',
        },
        publicPath: document.getElementById("getAsset").src,
        configuracion: {
              headers: {
                  'content-type': 'multipart/form-data',
                  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
              }
        },
        permiso:0,
        confi_actual:[],
        cargo:'',
        sede:'',
        grado:'',
        tiposedes:[],
        tipocargos:[],
        tipogrados:[],
        nuevasede: 0,
        nuevocargo:0,
        nuevogrado:0,
        nombres:'',
        paterno:'',
        materno:'',
        familia_efectivo: [],
        alergias_efectivo: [],
        armamento_efectivo: [],
        domicilio_efectivo: [],
        enfermedades_efectivo: [],
        profesiones_efectivo: [],
          // nombrescompletos:'',
          links:{
                obtener_tiposede : 'api/tiposedes',
                obtener_tipocargo : 'api/tipocargos',
                obtener_tipogrado: 'api/tipogrados',
                editar_nombre:'secretario/personal/editar_nombre',
                editar_sede:'secretario/personal/editar_sede',
                editar_cargo:'secretario/personal/editar_cargo',
                editar_grado:'secretario/personal/editar_grado',
                consulta_sede:'api/consultarsede/',
                consulta_cargo:'api/consultarcargo/',
                consulta_grado:'api/consultargrado/',
                consulta_nombre:'secretario/personal/personal_consulta',
                // familiar_consultar:'familiar_consulta',
                tipofamiliar : 'api/tipofamiliar',
                tipodepartamento : 'api/tipodepartamento',
                tipoprovincia : 'api/tipoprovincia/',
                tipodistrito : 'api/tipodistrito/',

                EditarChecknames:'gestion_personal/EditarChecknames',
                EditarDatosDeContacto:'gestion_personal/EditarDatosDeContacto',
                EditarDetallesFisicos:'gestion_personal/EditarDetallesFisicos',
                EditarRedesSociales:'gestion_personal/EditarRedesSociales',
                EditarEstadoCivil:'gestion_personal/EditarEstadoCivil',
                AgregarContactoEmergencia:'gestion_personal/AgregarContactoEmergencia',
                AgregarDomicilioTransito:'gestion_personal/AgregarDomicilioTransito',
                AgregarLicenciaConducir:'gestion_personal/AgregarLicenciaConducir',
                AgregarArmamento:'gestion_personal/AgregarArmamento',
                AgregarProfesiones: 'gestion_personal/AgregarProfesiones',
                AgregarEnfermedadesCronicas: 'gestion_personal/AgregarEnfermedadesCronicas',
                AgregarAlergiasMedicamentosAlimentos : 'gestion_personal/AgregarAlergiasMedicamentosAlimentos',
                EliminarDomicilioTransito: 'gestion_personal/EliminarDomicilioTransito',
                EliminarArmamento: 'gestion_personal/EliminarArmamento',
                EliminarProfesiones: 'gestion_personal/EliminarProfesiones',
                EliminarEnfermedades: 'gestion_personal/EliminarEnfermedades',
                EliminarAlergias: 'gestion_personal/EliminarAlergias',
    
          },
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
          nuevotipofamiliar: 0,
          nuevotelefonofamiliar: 0,
          nuevonombrefamiliar: '',
          tipodepartamento: [],
          tipoprovincia: [],
          tipodistrito: [],
          tipofamiliar:[],
          start: null,
          center: { lat: 	-12.046374, lng: -77.042793 },
          currentPlace: null,
          markers: [],
          places: [],
          latitud_ubicacion: null,
          longitud_ubicacion: null,
          locations: [],
          formatedAddresses: []

      }
  },
  mounted() {
    this.obtener_tiposedes();
    this.obtener_tipocargos();
    this.obtener_tipogrados();
    this.consulta_nombres();
    // this.EditarNombre();
    this.geolocate();
		axios.get(this.publicPath+this.links.tipofamiliar)
		.then((response) => {
			this.tipofamiliar=response.data.data;
		});
		axios.get(this.publicPath+this.links.tipodepartamento)
		.then((response) => {
			this.tipodepartamento=response.data.data;
		});
  },

  methods: {
    addMarker() {
      if (this.currentPlace) {
        const marker = {
          lat: this.currentPlace.geometry.location.lat(),
          lng: this.currentPlace.geometry.location.lng(),
        };
        this.markers.push({ position: marker });
        this.places.push(this.currentPlace);
        this.center = marker;
        this.currentPlace = null;
      }
    },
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
    obtener_tiposedes(){
      axios.get(this.publicPath + this.links.obtener_tiposede)
      .then((response) => {
          this.tiposedes=response.data.data;
      });
    },
    obtener_tipocargos(){
      axios.get(this.publicPath + this.links.obtener_tipocargo)
      .then((response) => {
          this.tipocargos=response.data.data;
      });
    },
    obtener_tipogrados(){
      axios.get(this.publicPath + this.links.obtener_tipogrado)
      .then((response) => {
          this.tipogrados=response.data.data;
      });
    },
    consulta_nombres(){
      let cip = this.$route.params.cip;
      let formData = new FormData();
      formData.append('cip', cip);
      axios.post(this.publicPath + this.links.consulta_nombre,formData,this.configuracion)
      .then((response) => {
          this.confi_actual=response.data.data[0];

          this.familia_efectivo=response.data.familia;
          this.alergias_efectivo=response.data.alergias;
          this.armamento_efectivo=response.data.armamento;
          this.domicilio_efectivo=response.data.domicilio;
          this.enfermedades_efectivo=response.data.enfermedades;
          this.profesiones_efectivo=response.data.profesiones;

          this.permiso = response.data.consulta;
          this.ConsultarCargo(this.confi_actual.cargo);
          this.ConsultarSede(this.confi_actual.sede);
          this.ConsultarGrado(this.confi_actual.tabgrado);
          this.nombres = this.confi_actual.nombres;
          this.paterno = this.confi_actual.ape_paterno;
          this.materno = this.confi_actual.ape_materno;
          //detalles de contacto
          this.detalles_contacto.numeropersonal = this.confi_actual.celular_personal;
          this.detalles_contacto.numeroasignado = this.confi_actual.celular_institucional;
          this.detalles_contacto.telefonopersonal = this.confi_actual.telefono_personal;
          this.detalles_contacto.telefonoasignado = this.confi_actual.telefono_institucional;
          this.detalles_contacto.correopersonal = this.confi_actual.correo_personal;
          this.detalles_contacto.correoinstitucional = this.confi_actual.correo_institucional;
          //detalles fisicos
          this.detallesfisicos.talla = this.confi_actual.talla;
          this.detallesfisicos.peso = this.confi_actual.peso;
          this.detallesfisicos.sangre = this.confi_actual.grupo_sanguineo;
          this.detallesfisicos.calzado = this.confi_actual.talla_calzado;
          this.detallesfisicos.gorra = this.confi_actual.talla_gorra;
          this.detallesfisicos.camisa = this.confi_actual.talla_camisa;
          this.detallesfisicos.chompa = this.confi_actual.talla_chompa;
          this.detallesfisicos.pantalon = this.confi_actual.talla_pantalon;
          this.detallesfisicos.casaca = this.confi_actual.talla_casaca;
          // detalles redes sociales
          this.detallesRedesSociales.facebook = this.confi_actual.facebook;
          this.detallesRedesSociales.instagram = this.confi_actual.instagram;
          this.detallesRedesSociales.tiktok = this.confi_actual.titok;
          this.detallesRedesSociales.twitter = this.confi_actual.twitter;
          //cheksnames
          if(this.confi_actual.proceso_judicial == "SI"){this.checkedNames.push("judicial");}
          if(this.confi_actual.proceso_administrativo == "SI"){this.checkedNames.push("administrativo");}
          if(this.confi_actual.tiene_correctivo == "SI"){this.checkedNames.push("correlativo");}
          if(this.confi_actual.tiene_suspensiones == "SI"){this.checkedNames.push("suspension");}
          if(this.confi_actual.tiene_condecoracion == "SI"){this.checkedNames.push("condecoracion");}
          if(this.confi_actual.tiene_descanso_medico == "SI"){this.checkedNames.push("descanso");}
          if(this.confi_actual.paso_ficha_anual == "SI"){this.checkedNames.push("ficha");}
          if(this.confi_actual.paso_examen_poligracia == "SI"){this.checkedNames.push("poligrafia");}
          if(this.confi_actual.viajo_extranjero == "SI"){this.checkedNames.push("extranjero");}
          //ESTADO CIVIL 
          this.detalleestadocivil = this.confi_actual.estado_civil;
          //   departamento:0,
          //   provincia:0,
          //   distrito:0,
          //   domicilio:"DOMICILIO S/N",
          //   comisaria:"COMISARIA S/N",
          // };
          //  nuevotipofamiliar: 0,
          this.nuevotelefonofamiliar = this.confi_actual.emergencia_nro_llamar;
          this.nuevonombrefamiliar = this.confi_actual.emergencia_nombre
      });
    },
    EditarChecknames(){
      let formData = new FormData();
      formData.append('id', this.confi_actual.contexto);
      for (var i = 0; i < this.checkedNames.length; i++) {
          formData.append(`check_${this.checkedNames[i]}`, "SI");
      }
      axios.post(this.publicPath + this.links.EditarChecknames,formData,this.configuracion)
      .then((response) => {
        if(response.status == 200){
          this.Actualizado_ok();
        }else{
          this.Actualizado_error();
        }
      });
    },    
    EditarDatosDeContacto(){
      let formData = new FormData();
      formData.append('id', this.confi_actual.contexto);
			if(this.detalles_contacto.numeropersonal != this.confi_actual.celular_personal){
			  			formData.append('numeropersonal', this.detalles_contacto.numeropersonal);
              this.confi_actual.celular_personal = this.detalles_contacto.numeropersonal;
      }
      if(this.detalles_contacto.correopersonal != this.confi_actual.correo_personal){
			  			formData.append('correopersonal', this.detalles_contacto.correopersonal);
              this.confi_actual.correo_personal = this.detalles_contacto.correopersonal;
      }
      if(this.detalles_contacto.telefonopersonal != this.confi_actual.telefono_personal){
			  			formData.append('telefonopersonal', this.detalles_contacto.telefonopersonal);
              this.confi_actual.telefono_personal = this.detalles_contacto.telefonopersonal;
      }
      if(this.detalles_contacto.numeroasignado != this.confi_actual.celular_institucional){
			  formData.append('numeroasignado', this.detalles_contacto.numeroasignado);	
        this.confi_actual.celular_institucional = this.detalles_contacto.numeroasignado;
      }
      if(this.detalles_contacto.correoinstitucional != this.confi_actual.correo_institucional){
			  	formData.append('correoinstitucional', this.detalles_contacto.correoinstitucional);
          this.confi_actual.correo_institucional = this.detalles_contacto.correoinstitucional;
      }
      if(this.detalles_contacto.telefonoasignado != this.confi_actual.telefono_institucional){
			  formData.append('telefonoasignado', this.detalles_contacto.telefonoasignado);
        this.confi_actual.telefono_institucional = this.detalles_contacto.telefonoasignado;
      }
      axios.post(this.publicPath + this.links.EditarDatosDeContacto,formData,this.configuracion)
      .then((response) => {
        if(response.status == 200){
          this.Actualizado_ok();
        }else{
          this.Actualizado_error();
        }
      });
    },
    EditarDetallesFisicos(){
      let formData = new FormData();
      formData.append('id', this.confi_actual.contexto);
			if(this.detallesfisicos.talla != this.confi_actual.talla){
			  formData.append('talla', this.detallesfisicos.talla);
        this.confi_actual.talla = this.detallesfisicos.talla;
      }
      if(this.detallesfisicos.peso != this.confi_actual.peso){
			  formData.append('peso', this.detallesfisicos.peso);
        this.confi_actual.peso = this.detallesfisicos.peso;
      }
      if(this.detallesfisicos.sangre != this.confi_actual.grupo_sanguineo){
			  formData.append('sangre', this.detallesfisicos.sangre);
        this.confi_actual.grupo_sanguineo = this.detallesfisicos.sangre;
      }
      if(this.detallesfisicos.calzado != this.confi_actual.talla_calzado){
			  formData.append('calzado', this.detallesfisicos.calzado);
        this.confi_actual.talla_calzado = this.detallesfisicos.calzado;
      }
      if(this.detallesfisicos.gorra != this.confi_actual.talla_gorra){
			  formData.append('gorra', this.detallesfisicos.gorra);
        this.confi_actual.talla_gorra = this.detallesfisicos.gorra;
      }
       if(this.detallesfisicos.camisa != this.confi_actual.talla_camisa){
			  formData.append('camisa', this.detallesfisicos.camisa);
        this.confi_actual.talla_camisa = this.detallesfisicos.camisa;
      }
      if(this.detallesfisicos.chompa != this.confi_actual.talla_chompa){
			  formData.append('chompa', this.detallesfisicos.chompa);
        this.confi_actual.talla_chompa = this.detallesfisicos.chompa;
      }
      if(this.detallesfisicos.pantalon != this.confi_actual.talla_pantalon){
			  formData.append('pantalon', this.detallesfisicos.pantalon);
        this.confi_actual.talla_pantalon = this.detallesfisicos.pantalon;
      }
      if(this.detallesfisicos.casaca != this.confi_actual.talla_casaca){
			  formData.append('casaca', this.detallesfisicos.casaca);
        this.confi_actual.talla_casaca = this.detallesfisicos.casaca;
      }
      axios.post(this.publicPath + this.links.EditarDetallesFisicos,formData,this.configuracion)
        .then((response) => {
          if(response.status == 200){
            this.Actualizado_ok();
          }else{
            this.Actualizado_error();
          }
        });
    },
    EditarRedesSociales(){
       let formData = new FormData();
      formData.append('id', this.confi_actual.contexto);
			if(this.detallesRedesSociales.facebook != this.confi_actual.facebook){
			  formData.append('facebook', this.detallesRedesSociales.facebook);
        this.confi_actual.facebook = this.detallesRedesSociales.facebook;
      }
      if(this.detallesRedesSociales.instagram != this.confi_actual.instagram){
			  formData.append('instagram', this.detallesRedesSociales.instagram);
        this.confi_actual.instagram = this.detallesRedesSociales.instagram;
      }
      if(this.detallesRedesSociales.tiktok != this.confi_actual.titok){
			  formData.append('tiktok', this.detallesRedesSociales.tiktok);
        this.confi_actual.titok = this.detallesRedesSociales.tiktok;
      }
      if(this.detallesRedesSociales.twitter != this.confi_actual.twitter){
			  formData.append('twitter', this.detallesRedesSociales.twitter);
        this.confi_actual.twitter = this.detallesRedesSociales.twitter;
      }
      axios.post(this.publicPath + this.links.EditarRedesSociales,formData,this.configuracion)
        .then((response) => {
          if(response.status == 200){
            this.Actualizado_ok();
          }else{
            this.Actualizado_error();
          }
        });
    },
    EditarEstadoCivil(){
      let formData = new FormData();
      formData.append('id', this.confi_actual.contexto);
			if(this.detalleestadocivil != this.confi_actual.estado_civil){
			  formData.append('detalleestadocivil', this.detalleestadocivil);
        this.confi_actual.estado_civil = this.detalleestadocivil;
      }
      axios.post(this.publicPath + this.links.EditarEstadoCivil,formData,this.configuracion)
        .then((response) => {
          if(response.status == 200){
            this.Actualizado_ok();
          }else{
            this.Actualizado_error();
          }
        });
    },
    AgregarContactoEmergencia(){
      if(this.nuevotelefonofamiliar.length < 5 || this.nuevonombrefamiliar.length < 5){
        this.complete_el_formulario();
      }else{
        let formData = new FormData();
        formData.append('id', this.confi_actual.contexto);
        //emergencia
        formData.append('nuevotipofamiliar', this.nuevotipofamiliar);
        formData.append('nuevotelefonofamiliar', this.nuevotelefonofamiliar);
        formData.append('nuevonombrefamiliar', this.nuevonombrefamiliar);
        axios.post(this.publicPath + this.links.AgregarContactoEmergencia,formData,this.configuracion)
          .then((response) => {
            if(response.status == 200){
              this.Actualizado_ok();
            }else{
              this.Actualizado_error();
            }
          });
      }
      
    },
    AgregarDomicilioTransito(){
			 if(this.detallesTransito.departamento == 0 || this.detallesTransito.provincia == 0 || this.detallesTransito.distrito == 0 || this.latitud_ubicacion == null || this.longitud_ubicacion == null){
         this.complete_el_formulario();
      }else{
         let formData = new FormData();
          formData.append('id', this.confi_actual.contexto);
          formData.append('departamento', this.detallesTransito.departamento);
          formData.append('provincia', this.detallesTransito.provincia);
          formData.append('distrito', this.detallesTransito.distrito);
          formData.append('domicilio', this.detallesTransito.domicilio);
          formData.append('comisaria', this.detallesTransito.comisaria);
          formData.append('latitud_ubicacion', this.latitud_ubicacion);
          formData.append('longitud_ubicacion', this.longitud_ubicacion);
           axios.post(this.publicPath + this.links.AgregarDomicilioTransito,formData,this.configuracion)
            .then((response) => {
              if(response.status == 200){
                this.Actualizado_ok();
              }else{
                this.Actualizado_error();
              }
            });
      }
     
    },
    AgregarLicenciaConducir(){
      if(this.numerolicencia.length == 0 || this.categorialicencia.length == 0 || this.fechavenccelicencia.length == 0){
         this.complete_el_formulario();
      }else{
         let formData = new FormData();
          formData.append('id', this.confi_actual.contexto);
          formData.append('numerolicencia', this.numerolicencia);
          formData.append('categorialicencia', this.categorialicencia);
          formData.append('fechavenccelicencia', this.fechavenccelicencia);
          axios.post(this.publicPath + this.links.AgregarLicenciaConducir,formData,this.configuracion)
            .then((response) => {
              if(response.status == 200){
                this.Actualizado_ok();
              }else{
                this.Actualizado_error();
              }
            });
      }
    },
    AgregarArmamento(){
          //armamento
          let formData = new FormData();
          formData.append('id', this.confi_actual.contexto);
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
          axios.post(this.publicPath + this.links.AgregarArmamento,formData,this.configuracion)
          .then((response) => {
            if(response.status == 200){
              this.Actualizado_ok();
              this.detallesarmamento_particular = [];
              this.detallesarmamento_estado = [];
            }else{
              this.Actualizado_error();
            }
          });
      
    },
    AgregarProfesiones(){
      if(this.total_profesiones == 0 || this.detalles_profesiones.length == 0 ){
         this.complete_el_formulario();
      }else{
          //armamento
          let formData = new FormData();
          formData.append('id', this.confi_actual.contexto);
          formData.append('tieneprofesiones', this.tieneprofesiones);
          formData.append('total_profesiones', this.total_profesiones);
          for (let i = 0; i < this.detalles_profesiones.length; i++) {
            formData.append(`profesiones_nombre_[${i}]`, this.detalles_profesiones[i].nombre);
          }
          axios.post(this.publicPath + this.links.AgregarProfesiones,formData,this.configuracion)
          .then((response) => {
            if(response.status == 200){
              this.Actualizado_ok();
              this.detalles_profesiones = [];
            }else{
              this.Actualizado_error();
            }
          });
      }
    },
    AgregarEnfermedadesCronicas(){
      if(this.total_enfermedades == 0 || this.detalles_enfermedadescronicas.length == 0 ){
         this.complete_el_formulario();
      }else{
          let formData = new FormData();
          formData.append('id', this.confi_actual.contexto);
          formData.append('tieneenfermedadcronica', this.tieneenfermedadcronica);
          formData.append('total_enfermedades', this.total_enfermedades);
          for (let i = 0; i < this.detalles_enfermedadescronicas.length; i++) {
            formData.append(`enfermedad_nombre_[${i}]`, this.detalles_enfermedadescronicas[i].nombre);
          }
          axios.post(this.publicPath + this.links.AgregarEnfermedadesCronicas,formData,this.configuracion)
          .then((response) => {
            if(response.status == 200){
              this.Actualizado_ok();
              this.detalles_enfermedadescronicas = [];
            }else{
              this.Actualizado_error();
            }
          });
      }
    },
    AgregarAlergiasMedicamentosAlimentos(){
      if(this.total_alergias == 0 || this.detalles_lasalergias.length == 0 ){
         this.complete_el_formulario();
      }else{
          let formData = new FormData();
          formData.append('id', this.confi_actual.contexto);
          formData.append('tienealergias', this.tienealergias);
          formData.append('total_alergias', this.total_alergias);
          for (let i = 0; i < this.detalles_lasalergias.length; i++) {
            formData.append(`alergias_nombre_[${i}]`, this.detalles_lasalergias[i].nombre);
          }
          axios.post(this.publicPath + this.links.AgregarAlergiasMedicamentosAlimentos,formData,this.configuracion)
          .then((response) => {
            if(response.status == 200){
              this.Actualizado_ok();
              this.detalles_lasalergias = [];
            }else{
              this.Actualizado_error();
            }
          });
      }
    },
    EditarNombre(){
      let formData = new FormData();
      formData.append('id', this.confi_actual.contexto);
      formData.append('cip', this.confi_actual.cip);
      formData.append('nombres', this.nombres);
      formData.append('paterno', this.paterno);
      formData.append('materno', this.materno);
      // formData.append('nombrescompletos',this.nombrescompletos);

      axios.post(this.publicPath + this.links.editar_nombre,formData,this.configuracion)
      .then((response) => {
        if(response.status == 200){
          this.Actualizado_ok();
        }else{
          this.Actualizado_error();
        }
      });
    },
    EditarSede(){
      let formData = new FormData();
      formData.append('sede', this.nuevasede);
      formData.append('id', this.confi_actual.contexto);
      formData.append('cip', this.confi_actual.cip);
      axios.post(this.publicPath + this.links.editar_sede,formData,this.configuracion)
      .then((response) => {
        if(response.status == 200){
          this.ConsultarSede(this.nuevasede);
          this.Actualizado_ok();
        }else{
          this.Actualizado_error();
        }

      });
    },
    EditarCargo(){
      let formData = new FormData();
      formData.append('cargo', this.nuevocargo);
      formData.append('id', this.confi_actual.contexto);
      formData.append('cip', this.confi_actual.cip);
    
      axios.post(this.publicPath + this.links.editar_cargo,formData,this.configuracion)
      .then((response) => {
        if(response.status == 200){
          this.ConsultarCargo(this.nuevocargo);
          this.Actualizado_ok();
        }else{
          this.Actualizado_error();
        }
      });
    },
    EditarGrado(){
      let formData = new FormData();
      formData.append('grado', this.nuevogrado);
      formData.append('id', this.confi_actual.contexto);
      formData.append('cip', this.confi_actual.cip);
      
      axios.post(this.publicPath + this.links.editar_grado,formData,this.configuracion)
      .then((response) => {
        if(response.status == 200){
          this.ConsultarGrado(this.nuevogrado);
          this.Actualizado_ok();
        }else{
          this.Actualizado_error();
        }
      });
    },
    ConsultarSede(id){
      axios.get(`${this.publicPath + this.links.consulta_sede + id}`)
      .then((response) => {
          this.sede=response.data.data.nombre;
      });
    },
    ConsultarCargo(id){
      axios.get(`${this.publicPath + this.links.consulta_cargo + id}`)
      .then((response) => {
          this.cargo=response.data.data.nombre;
      });
    },
    ConsultarGrado(id){
      axios.get(`${this.publicPath + this.links.consulta_grado + id}`)
      .then((response) => {
          this.grado=response.data.data.nombre;
      });
    },
    notiene_familia(){
      Vue.swal({
            icon: 'success',
            title: 'Correcto...',
            text: 'Los datos ingresados se actualizaron!',
            footer: '<a href>Si tienes algún problema comunicate con área de desarrollo</a>'
      });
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
    complete_el_formulario(){
      Vue.swal({
        icon: 'error',
        title: 'Completa el formulario...',
        text: 'Los datos ingresados no son válidos!',
        footer: ''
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
    geolocalizar_agente(lat,long){
      let ruta = `https://google.com/maps/search/${lat}%09${long}`;
      window.open(ruta, 'download_window', 'toolbar=1,location=no,directories=0,status=1,scrollbars=0,resizeable=0,width=800px,height=650px,top=0,left=0');
      window.focus();
    },
    EliminarDomicilioTransito(indexreg,domicilio,latitud,longitud,fecha_reg){
      if(fecha_reg == '' || fecha_reg == null){
         this.complete_el_formulario();
      }else{
          let formData = new FormData();
          formData.append('id', this.confi_actual.contexto);
          formData.append('domicilio', domicilio);
          formData.append('latitud', latitud);
          formData.append('longitud', longitud);
          formData.append('fecha_reg', fecha_reg);
          axios.post(this.publicPath + this.links.EliminarDomicilioTransito,formData,this.configuracion)
          .then((response) => {
            if(response.status == 200){
              this.Actualizado_ok();
              this.domicilio_efectivo.splice(indexreg, 1);
            }else{
              this.Actualizado_error();
            }
          });
      }
    },
    EliminarArmamento(indexreg,procedencia,serie,licencia,fecha_reg){
       if(fecha_reg == '' || fecha_reg == null){
         this.complete_el_formulario();
      }else{
          let formData = new FormData();
          formData.append('id', this.confi_actual.contexto);
          formData.append('procedencia', procedencia);
          formData.append('serie', serie);
          formData.append('licencia', licencia);
          formData.append('fecha_reg', fecha_reg);
          axios.post(this.publicPath + this.links.EliminarArmamento,formData,this.configuracion)
          .then((response) => {
            if(response.status == 200){
              this.Actualizado_ok();
              this.armamento_efectivo.splice(indexreg, 1);
            }else{
              this.Actualizado_error();
            }
          });
      }
    },
    EliminarProfesiones(indexreg,nombre,fecha_reg){
       if(fecha_reg == '' || fecha_reg == null){
         this.complete_el_formulario();
      }else{
          let formData = new FormData();
          formData.append('id', this.confi_actual.contexto);
          formData.append('nombre', nombre);
          formData.append('fecha_reg', fecha_reg);
          axios.post(this.publicPath + this.links.EliminarProfesiones,formData,this.configuracion)
          .then((response) => {
            if(response.status == 200){
              this.Actualizado_ok();
              this.profesiones_efectivo.splice(indexreg, 1);
            }else{
              this.Actualizado_error();
            }
          });
      }
    },
    EliminarEnfermedades(indexreg,nombre,fecha_reg){
       if(fecha_reg == '' || fecha_reg == null){
         this.complete_el_formulario();
      }else{
          let formData = new FormData();
          formData.append('id', this.confi_actual.contexto);
          formData.append('nombre', nombre);
          formData.append('fecha_reg', fecha_reg);
          axios.post(this.publicPath + this.links.EliminarEnfermedades,formData,this.configuracion)
          .then((response) => {
            if(response.status == 200){
              this.Actualizado_ok();
              this.enfermedades_efectivo.splice(indexreg, 1);
            }else{
              this.Actualizado_error();
            }
          });
      }
    },
    EliminarAlergias(indexreg,nombre,fecha_reg){
       if(fecha_reg == '' || fecha_reg == null){
         this.complete_el_formulario();
      }else{
          let formData = new FormData();
          formData.append('id', this.confi_actual.contexto);
          formData.append('nombre', nombre);
          formData.append('fecha_reg', fecha_reg);
          axios.post(this.publicPath + this.links.EliminarAlergias,formData,this.configuracion)
          .then((response) => {
            if(response.status == 200){
              this.Actualizado_ok();
              this.alergias_efectivo.splice(indexreg, 1);
            }else{
              this.Actualizado_error();
            }
          });
      }
    },

  }
}
</script>

<style>

</style>