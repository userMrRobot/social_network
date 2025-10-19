<template>
    <div class="w-96 mx-auto mt-3">
        <div class="">
            <input v-model="name" type="text" placeholder="Введите имя"
            class="w-96 p-1 mb-2 border border-inherit rounded-lg">
        </div>

        <div class="">
            <input v-model="email" type="email" placeholder="Введите email"
                   class="w-96 p-1 mb-2 border border-inherit rounded-lg">
        </div>

        <div class="">
            <input v-model="password" type="password" placeholder="Введите пароль"
                   class="w-96 p-1 mb-2 border border-inherit rounded-lg">
        </div>

        <div class="">
            <input v-model="password_confirmation" type="password" placeholder="Повторите пароль"
                   class="w-96 p-1 mb-2 border border-inherit rounded-lg">
        </div>

        <input @click.prevent="register" type="submit" value="Зарегестрировать"
        class="block float-right mx-auto w-40 p-1 bg-sky-400 text-white rounded-lg">

    </div>
</template>

<script>
import Cookies from 'js-cookie'
export default {
    name: 'Reg',
    data() {
        return {
            name: null,
            email: null,
            password: null,
            password_confirmation: null,
        }
    },

    methods: {
        register() {
            axios.get('/sanctum/csrf-cookie').then(response => {
                axios.post('/register', {
                    name: this.name,
                    email: this.email,
                    password: this.password,
                    password_confirmation: this.password_confirmation
                })
                    .then(res => {

                        const xsrfToken = Cookies.get('XSRF-TOKEN');
                        console.log(xsrfToken);

                        localStorage.setItem('auth_token', xsrfToken)
                        this.$router.push({name: 'user.home'})
                    })
                    .catch(e => {
                        console.log(e)
                    })
            })
                .catch();

        }
    }

}
</script>

