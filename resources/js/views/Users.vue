<template>
    <div  class="w-96 mx-auto my-5">
        <h1>Список пользователей</h1>
        <div class="" v-if="users">

        <div v-for="user in users" class="my-3 flex items-center justify-between">
            <router-link :to="{name: 'user.show', params: {id: user.id}}">
            <p>{{user.id}}</p>
            <p>{{user.name}}</p>
            <p>{{user.email}}</p>
            </router-link>
            <div class="">
                <a href="#" @click.prevent="toggle_following(user)"
                   :class="['block p-2 w-32 text-center text-sm rounded-3xl', user.is_followed ? 'bg-white text-bg-sky-500 border-1 border-color-bg-sky-500':'bg-sky-500 text-white']">
                   {{user.is_followed ? 'Отписаться' : 'Подписаться'}} </a>
            </div>

        </div>


    </div>
    </div>
</template>
<script>
export default {
    name: 'Users',
    data(){
        return{
            users: []
        }
    },
    mounted() {
        this.getUsers()
    }
    ,

    methods: {
        getUsers(){
            axios.get('/api/users')
                .then(res => {

                    this.users = res.data.data
                })
                .catch(e => {
                    console.log(e)
                })

        },

        toggle_following(user){
            axios.get(`/api/users/${user.id}/toggle_followings`)
                .then(res => {
                    user.is_followed = res.data.is_followed
                    console.log(user)
                })
        }
    }
}
</script>

