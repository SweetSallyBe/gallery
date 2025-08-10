<template>
  <div class="">
    <artist-card
        v-for="(artist, index) in artists"
        :artist="artist"
        :href="artist['@id']"
        :index="index"
    />
  </div>
</template>
<script>
import {getArtists} from "@/js/services/artists-services";
import ArtistCard from "@/artists/components/card";

export default {
  name: 'ArtistOverview',
  components: {
    ArtistCard,
  },
  props: {},
  data() {
    return {
      artists: [],
    }
  },
  async mounted() {
    let response;
    try {
      response = await getArtists(100);
    } catch (e) {
      console.log(e);
    }
    this.artists = response.data['hydra:member'];
  }
}
</script>