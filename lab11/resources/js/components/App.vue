<template>
    <div v-if="article != null" class="alert alert-primary" role="alert">
        Добавлена новая статья
        <strong>
            <a :href="`/articles/${article.id}`">{{ article.name }}</a>
        </strong>
    </div>
</template>

<script>
    export default {
        data() {
            return {
                article: null,
            };
        },

        created() {
            // Слушатель Laravel Echo: канал вещания 'test', событие NewArticleEvent
            window.Echo.channel('test').listen('NewArticleEvent', (payload) => {
                console.log(payload);

                this.article = payload.article;
            });
        },
    };
</script>
