import { createRouter, createWebHistory } from 'vue-router';


const routes = [
    { path: '/users/login', component: () => import('../views/Login.vue'), name: 'user.login'},
    { path: '/users/index', component: () => import('../views/Users.vue'), name: 'user.index'},
    { path: '/users/:id/show', component: () => import('../views/Show.vue'), name: 'user.show'},
    { path: '/users/news', component: () => import('../views/News.vue'), name: 'user.news'},
    { path: '/users/register', component: () => import('../views/Register.vue'), name: 'user.register'},
    { path: '/users/home', component: () => import('../views/Home.vue'), name: 'user.home'},
    // { path: '/logout', component: () => import('../views/Home.vue'), name: 'user.home'},

];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach(async (to, from, next) => {

    // axios.get('/api/user')
    //     .catch(e => {
    //         console.log(e.response)
    //         // if (e.response.status === 401){
    //
    //             // localStorage.key('auth_token') ? localStorage.removeItem('auth_token') : ''
    //         // }
    //     })
    const token = localStorage.getItem('auth_token')

    if(!token){
        if(to.name === 'user.login' || to.name === 'user.register'){
            return  next()
        }
        else{
            return next({name: 'user.login'})
        }
    }

    if(token){
        if(to.name === 'user.login' || to.name === 'user.register'){
            return next({name: 'user.home'})
        }
    }

    next()
})

export default router;
