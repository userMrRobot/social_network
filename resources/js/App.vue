<template>
    <div class="flex justify-between p-8 w-96 mx-auto">

        <div class="">

            <router-link v-if="!token" :to="{name: 'user.register'}" class="text-sky-500">Регистрация </router-link>
            <router-link v-if="!token"  :to="{name: 'user.login'}" class="text-sky-500">Логин </router-link>
            <router-link v-if="token"  :to="{name: 'user.index'}" class="text-sky-500">Пользователи </router-link>
            <router-link v-if="token"  :to="{name: 'user.news'}" class="text-sky-500">Новости </router-link>
            <router-link v-if="token" :to="{name: 'user.home'}" class="text-sky-500">Домашняя </router-link>
            <a href="" v-if="token"  @click.prevent="logout" class="text-sky-500">Выйти</a>
            <router-view></router-view>
        </div>

    </div>
</template>


<script>


export default {
    name: 'App',

    data(){
        return{
            token: null
        }
    },
    mounted() {
        this.getToken()
    },

    watch: {
        $route(to, from){
            this.getToken()
        }
    },

    // updated() {
    //     this.getToken()
    // },

    methods: {

        getToken(){
            this.token = localStorage.getItem('auth_token')
        },

        logout(){
            axios.post('/logout')
                .then(res =>{
                    localStorage.removeItem('auth_token')
                    this.$router.push({name: 'user.login'})
                })
        }
    }

}
</script>
