import Vue from 'vue'
import VueRouter from 'vue-router'
Vue.use(VueRouter)

export default new VueRouter({
    mode: 'history',
    routes: [
        {
            path:'/superbuho/colegios',
            name:'colegios',
            component : require('./pages/superbuho/colegios.vue').default
        },
        
        {
            path:'/superbuho/nota_agente/',
            name:'nota_agente',
            component : require('./pages/superbuho/nota_agente.vue').default
        },
        {
            path:'/superbuho/lista_locales/:modalidadservicio',
            name:'lista_locales',
            component : require('./pages/superbuho/lista_locales.vue').default
        },
        {
            path:'/superbuho/reportes',
            name:'reportes',
            component : require('./pages/superbuho/reportes.vue').default
        },
        {
            path:'/superbuho/registro/:codigo/:local',
            name:'registro',
            component : require('./pages/superbuho/registro.vue').default
        },
        {
            path:'/superbuho/registro_reducido/:codigo/:local',
            name:'registro_reducido',
            component : require('./pages/superbuho/registro_reducido.vue').default
        },
        {
            path:'/superbuho/historial/:codigo/:local',
            name:'historial',
            component : require('./pages/superbuho/historial.vue').default
        },
        {
            path:'/superbuho/historial_reportes_jefes',
            name:'historial_reportes_jefes',
            component : require('./pages/superbuho/historial_reportes_jefes.vue').default
        },
        {
            path:'/superbuho/historial_na_jefes',
            name:'historial_na_jefes',
            component : require('./pages/superbuho/historial_na_jefes.vue').default
        },
        {
            path:'/superbuho/agentes_local/:codigo/:local',
            name:'agentes_local',
            component : require('./pages/superbuho/agentes_local.vue').default
        },
        {
            path:'/superbuho/rqs/:codigo/:local',
            name:'rqs',
            component : require('./pages/superbuho/rqs.vue').default
        },
        {
            path:'/superbuho/vips/:codigo/:local',
            name:'vips',
            component : require('./pages/superbuho/vips.vue').default
        },
        {
            path:'/superbuho/asignaciones',
            name:'asignaciones',
            component : require('./pages/superbuho/asignaciones.vue').default
        },
        {
            path:'/superbuho/escoger_local',
            name:'escoger_local',
            component : require('./pages/superbuho/escoger_local.vue').default
        },
        {
            path:'/superbuho/registrar_puntocritico',
            name:'registrar_puntocritico',
            component : require('./pages/superbuho/registrar_puntocritico.vue').default
        },
        {
            path:'/superbuho/mapa_reportes',
            name:'mapa_reportes',
            component : require('./pages/superbuho/mapa_reportes.vue').default
        },
        
        
    ]
})