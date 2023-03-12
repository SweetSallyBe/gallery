<template>

  <div class="flex justify-center p-2">
    <div class="block max-w-sm rounded-lg bg-white text-center shadow-lg dark:bg-neutral-700">
      <div class="p-6 h-96">
        <h5 class="mb-2 text-xl font-medium leading-tight text-neutral-800 dark:text-neutral-50">
          {{ work.titleShort }}
        </h5>
        <div class="mb-4 text-base text-neutral-600 dark:text-neutral-200 h-48 align-items-center">
          <img
              :alt="getPhotoAlt"
              :class="$style.image"
              class="h-full mx-auto"
              :src="getPhotoSource"/>
        </div>
        <div>
          <a :href="getArtistHref"
             type="button"
             class="button-default"
             data-te-ripple-init
             data-te-ripple-color="light">
            Bekijk de artiest
          </a>
        </div>
      </div>
      <div class="border-t-2 border-neutral-100 py-3 px-6 dark:border-neutral-600 dark:text-neutral-50">
        {{ artist.fullName }}
      </div>
    </div>
  </div>
</template>

<script>

import {PATH_PHOTOS, randomize} from "@/js/lib";
import {URL_ARTISTS} from "@/js/lib";
import {getArtistById, getArtists} from "@/js/services/artists-services";
import {getArtistUrl} from "@/js/services/api-services";

export default {
  name: 'IndexWorkGridCard',
  data() {
    return {
      artist: Object,
    }
  },
  computed: {
    async getArtistHref() {
      let response;
      try {
        response = await getArtistUrl(this.work.artist);
      } catch (e) {
        console.log(e);
      }
      return response.data.url;
    },
    getPhotoSource() {
      const firstPhoto = this.work.photos[0];
      if (firstPhoto) {
        return PATH_PHOTOS + firstPhoto.image;
      }
      return '';
    },
    getPhotoAlt() {
      return this.work.title + this.artist.fullName;
    }
  },
  async created() {
    let response;
    try {
      response = await getArtistById(this.work.artist);
    } catch (e) {
      console.log(e);
    }
    // this.artist = response.data;
  },
  props: {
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
    @apply block h-64 w-full rounded-t-lg object-cover object-center hover:opacity-75;
  }

  .title {
    @apply bg-white block w-full hover:opacity-75 hover:cursor-pointer h-12 px-2;
  }
}
</style>