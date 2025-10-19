<template>
    <div class=" my-4">

        <h4 class="text-lg my-3">{{ post.title }}</h4>
        <img class="mb-3" v-if="post.image_url" :src="post.image_url" alt="">
        <p> {{ post.content }} </p>

        <div v-if="post.reposted_post" class="p-4">

            <h4 class="text-lg my-3">{{ post.reposted_post.title }}</h4>
            <img class="mb-3" v-if="post.reposted_post.image_url" :src="post.reposted_post.image_url" alt="">
            <p> {{ post.reposted_post.content }} </p>
        </div>

        <div class="flex justify-between items-center mt-3">
            <div class="flex">
                <svg @click.prevent="touchLiked(post)" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor"
                     :class="['size-6 mr-2  stroke-sky-500 cursor-pointer ',
                 post.is_liked ? 'fill-sky-500 hover:fill-white' : 'fill-white hover:fill-sky-500']">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>
                </svg>
                <p class="text-left text-sm mr-3">{{ post.count_likes }}</p>
                <div class="flex">
                    <svg @click.prevent="showRepost" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         stroke-width="1.5" stroke="currentColor"
                         class="size-6 mr-2  stroke-sky-500 cursor-pointer fill-white hover:fill-sky-500">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5"/>
                    </svg>
                    <p class="text-left text-sm mr-3">{{post.reposts_count}}</p>
<!--                    post.reposted_by_post_count-->
                 </div>
            </div>
                <p class="text-right text-sm"> {{ post.date }}</p>


        </div>
        <div v-if="is_show_repost" class="">

            <div class="">
                <input v-model="title" class="rounded-3xl w-96 border-1 border-slate-400 p-2 mt-3" type="text"
                       placeholder="Название">

            </div>
            <div v-if="errors.title" class="text-sm text-red-500">
                <p v-for="error in errors.title">{{ error }}</p>
            </div>
            <div class="">
                <textarea v-model="content" class="rounded-3xl w-96 border-1 border-slate-400 p-2 mt-3"
                          placeholder="Содержимое поста"></textarea>
            </div>
            <div v-if="errors.content" class="text-sm text-red-500">
                <p v-for="error in errors.content">{{ error }}</p>
            </div>

            <div class="">
                <a href="#" @click.prevent="repostedPost(post)" class="mt-3 block p-2 w-35 bg-cyan-500 rounded-3xl text-center
                           hover:bg-yellow-300 ml-auto">Опубликовать</a>
            </div>


        </div>
        <div class="">

            <div class="">
                <!--показ комментов-->
                <div v-if="post.comments_count > 0" class="">

                    <a href="#" v-if="is_show_comment" @click.prevent="delComments(post)" class="mt-3 block p-2 w-50 bg-cyan-500 rounded-3xl text-center
                           hover:bg-yellow-300 ml-auto">Скрыть комментарии</a>
                    <a v-if="!is_show_comment" href="#" @click.prevent="getComments(post)" class="mt-3 block p-2 w-50 bg-cyan-500 rounded-3xl text-center
                           hover:bg-yellow-300 ml-auto">Показать комментарии</a>
                    <p></p>
                    <div v-if="is_show_comment" v-for="comment in comments" class="">
                        <p class="text-sm">{{ comment.user.name }}</p>
                        <p>{{ comment.body }}</p>
                        <p class="text-right text-sm">{{ comment.date }}</p>

                    </div>

                </div>

                <!--показ комментов-->
                <input v-model="body" class="rounded-3xl w-96 border-1 border-slate-400 p-2 mt-3" type="text"
                       placeholder="Напишите комментарий">
            </div>
            <svg @click.prevent="addComment(post)" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                 stroke-width="1.5" stroke="currentColor"
                 class="size-6 mr-2 mt-3 mx-auto  stroke-sky-500 cursor-pointer fill-white hover:fill-sky-500">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5"/>
            </svg>
            <div v-if="errors.body" class="text-sm text-red-500">
                <p v-for="error in errors.body">{{ error }}</p>
            </div>
        </div>
    </div>
</template>
<script>
import axios from "axios";
import login from "../views/Login.vue";

export default {

    name: 'PostsComponent',

    props: [
        'post'
    ],

    data() {
        return {
            title: '',
            content: '',
            body: '',
            is_show_repost: false,
            reposted: [],
            comments: [],
            errors: [],
            is_show_comment: false,

        }
    },

    methods: {
        touchLiked(post) {
            // console.log(post.id)
            axios.get(`/api/posts/${post.id}/toggle_liked`)
                .then(res => {
                    console.log(res.data.is_liked)
                    post.is_liked = res.data.is_liked
                    post.count_likes = res.data.count_likes

                })
                .catch(e => {
                    console.log(e)
                })
        },

        showRepost() {
            if (this.$route.fullPath !== '/users/home') {
                this.is_show_repost = !this.is_show_repost
            }


        },

        repostedPost(post) {
            axios.post(`/api/posts/${post.id}/reposted`, {title: this.title, content: this.content})
                .then(res => {
                    console.log(res)
                    this.title = ''
                    this.content = ''
                })
                .catch(error => {
                        this.errors = error.response.data.errors
                        console.log(this.errors)
                    }
                )
        },

        getComments(post) {
            axios.get(`/api/posts/${post.id}/comment_show`)
                .then(res => {
                    this.comments = res.data.data
                    this.is_show_comment = true
                })
                .catch(error => {
                    console.log(error)
                })

        },

        addComment(post) {
            axios.post(`/api/posts/${post.id}/comment`, {body: this.body})
                .then(res => {
                    this.body = ''
                    this.comments.unshift(res.data.data)
                    this.is_show_comment= true
                    // this.getComments(post)
                    console.log(res);
                })

                .catch(error => {

                    this.errors = error.response.data.errors

                })
        },

        delComments() {
            this.is_show_comment = false
            // this.comments = []
            console.log(this.is_show_comment)
        }
    }
}
</script>

