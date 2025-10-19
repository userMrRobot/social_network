<template>
    <div class="w-96 mx-auto">

        <div class="mb-3">
            <div class="">
                <input required v-model="title" class="rounded-3xl w-96 border-1 border-slate-400 p-2 mt-3" type="text" placeholder="Название">

            </div>
                <div v-if="errors.title" class="text-sm text-red-500">
                    <p v-for="error in errors.title">{{error}}</p>
                </div>
            <div class="">
                <textarea required v-model="content" class="rounded-3xl w-96 border-1 border-slate-400 p-2 mt-3" placeholder="Содержимое поста"></textarea>
            </div>
            <div v-if="errors.content" class="text-sm text-red-500">
                <p v-for="error in errors.content">{{ error }}</p>
            </div>

            <div class="flex items-center">
                <div class="">
                    <input @change="putImage"  ref="file" type="file" class="hidden">
                    <a href="#" class="mt-3 block p-2 w-35 bg-cyan-500 rounded-3xl text-center
                           hover:bg-yellow-300" @click.prevent="selectFile()">Картинка</a>
                </div>
                <div class="ml-5" v-if="image">
                    <a href="#" @click.prevent="this.image = null">Сбросить</a>
                </div>
            </div>

            <div v-if="image" class="mt-3">
                <img :src="image.url" alt="Картинка">
            </div>

            <div class="">
                <a href="#" @click.prevent="addPosts" class="mt-3 block p-2 w-35 bg-cyan-500 rounded-3xl text-center
                           hover:bg-yellow-300 ml-auto">Опубликовать</a>
            </div>
        </div>

        <div v-if="posts" class="">
            <h1 class="mb-8">Посты</h1>
            <posts-component v-for="post in posts" :post="post"></posts-component>

        </div>
    </div>
</template>
<script>
import PostsComponent from "../components/PostsComponent.vue";
export default {
    name: 'Home',

    data(){
        return{
            title: '',
            content: '',
            fileInput: '',
            image: null,
            posts: [],
            errors: [],
        }
    },

    components: {
        PostsComponent
    },

    mounted() {
        this.getPosts()
    },

    methods: {

        //метод получения постов
        getPosts(){
          axios.get('/api/posts')
              .then(res => {
                  console.log(res)
                  this.posts = res.data.data

              })
              .catch(e => {
                  console.log(e)
              })
        },

        //метод выбора картинки

        selectFile(){
            this.fileInput = this.$refs.file;
            this.fileInput.click();
        },

        //Метод загрузки всех выбраных картинок
        putImage(e){
            const file = e.target.files[0]
            const formData = new FormData()
            formData.append('image', file)

            axios.post('/api/post_images', formData)
                .then(res => {

                    this.image = res.data.data
                })
                .catch(e => {
                    console.log(e)
                })

        },

            //Метод добавления поста
        addPosts(){

                const image_id = this.image ? this.image.id : null
                axios.post('/api/posts', {title: this.title, content: this.content, image_id: image_id})
                    .then(res => {
                        if (res) {
                        this.image = null
                        this.title =''
                        this.content= ''
                        this.posts.unshift(res.data.data)}

                    })
                    .catch(error => {
                        this.errors = error.response.data.errors
                    })




        },


    }

}
</script>

