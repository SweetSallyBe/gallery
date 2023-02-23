<template>
  <div :class="$style.component">
    <div><img
        alt="gallery"
        :class="$style.image"
        src="https://picsum.photos/500"/></div>
    <div :class="$style.title">
      <a :href="href">{{ work.title.substr(1, 25) }}</a></div>
  </div>
</template>

<script>
export default {
  name: 'IndexWorkCard',
  props: {
    href: {
      type: String,
      required: true,
    },
    work: {
      type: Object,
      required: true
    }
  }
}
</script>

<style lang="scss" module>
.component {
  @apply p-1 md:p-2;
  .image {
    @apply block h-full w-full rounded-t-lg object-cover object-center hover:opacity-75;
  }

  .title {
    @apply bg-white block w-full hover:opacity-75 hover:cursor-pointer h-12 px-2;
  }
}
</style>