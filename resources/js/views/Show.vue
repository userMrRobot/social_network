
<template>
<div class="w-96 mx-auto">
    <h1 class="mb-8">Посты</h1>
    <div v-if="posts" class="">

        <posts-component v-for="post in posts" :post="post"></posts-component>

    </div>
</div>
</template>
<script>
import PostsComponent from "../components/PostsComponent.vue";

export default {

    name: 'ShowUsersPosts',
    data(){
        return{
            posts: null,
            userId: this.$route.params.id
        }
    },
    components: {PostsComponent},


    mounted() {
       this.getPosts()

    },

    methods: {
        getPosts(){
            axios.get(`/api/users/${this.userId}/posts`)
                .then(res => {
                    console.log(res)
                    this.posts = res.data.data
                })
                .catch(e => {
                    console.log(e)
                })
        }
    }
}
</script>

