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
import ArtistCard from "@/artists/components/card";
import axios from "axios";
import * as jsLib from "@/js/lib.js";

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
    const response = await axios.get('/api/artists?itemsPerPage=100', {
      headers: {
        email: jsLib.API_EMAIL,
        'X-AUTH-TOKEN': jsLib.API_TOKEN
      }
    });
    this.artists = response.data['hydra:member'];
  }
}
</script>