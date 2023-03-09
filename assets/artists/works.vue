<template>
  <div class="grid grid-cols-3">
    <index-work-card
        v-for="(work, index) in works"
        :work="work"
        :index="index"
      />
<!--    <artist-card-->
<!--        v-for="(artist, index) in artists"-->
<!--        :artist="artist"-->
<!--        :href="artist['@id']"-->
<!--        :index="index"-->
<!--    />-->
  </div>
</template>
<script>
import {getArtists} from "@/js/services/artists-services";
import {getWorks} from '@/js/services/works-services';
import ArtistCard from "@/artists/components/card";
import IndexWorkCard from "@/index/components/works/card";

export default {
  name: 'WorksOverview',
  components: {
    IndexWorkCard
    // ArtistCard,
  },
  props: {},
  data() {
    return {
      works: [],
    }
  },
  async mounted() {
    let response;
    try {
      response = await getWorks(100);
    } catch (e) {
      console.log(e);
    }
    this.works = response.data['hydra:member'];
  }
}
</script>