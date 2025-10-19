<template>
    <div class="w-96 mt-3 mx-auto">
        <div class="">
            <input v-model="email" type="email" placeholder="Введите email"
            class="w-96 p-1 mb-2 border border-inherit rounded-lg">
        </div>

        <div class="">
            <input v-model="password" type="password" placeholder="Введите пароль"
                   class="w-96 p-1 mb-2 border border-inherit rounded-lg">
        </div>

        <input @click.prevent="login" type="submit" value="Войти"
        class="block float-right mx-auto w-32 p-1 bg-sky-400 text-white rounded-lg">

    </div>
</template>

<script>
import Cookies from 'js-cookie'
export default {
    name: 'Login',

    data() {
        return {
            email: null,
            password: null,
        }
    },


    methods: {

        login() {

            axios.get('/sanctum/csrf-cookie')
                .then(response => {
                        axios.post('/login', {email: this.email, password: this.password})
                            .then(r => {
                                const xsrfToken = Cookies.get('XSRF-TOKEN');
                                console.log(xsrfToken);
                                // console.log(r.data.token);
                                // console.log(r.config)
                                localStorage.setItem('auth_token', xsrfToken)
                                this.$router.push({name: 'user.home'})
                            })
                            .catch(e => {
                                console.log(e.response.message)
                            })
                    }
                ).catch(
                e => {
                    console.log(e.response.message)
                }
            );

        }
    }


}
</script>
