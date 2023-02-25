<template>
  <div :class="$style.component">
    <div><img
        :alt="work.title"
        :class="$style.image"
        :src="getPhotoSource"/></div>
    <div :class="$style.title">
      <a :href="href">{{ work.title.substr(1, 25) }}</a></div>
  </div>
</template>

<script>

import {PATH_PHOTOS} from "@/js/lib";

export default {
  name: 'IndexWorkCard',
  computed: {
    getPhotoSource() {
      const firstPhoto = this.work.photos[0];
      if (firstPhoto) {
        return PATH_PHOTOS + firstPhoto.image;
      }
      return '';
    },
    getPhotoAlt() {
      return this.work.title + this.work.artist.firstName + this.work.artist.lastName;
    }
  },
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