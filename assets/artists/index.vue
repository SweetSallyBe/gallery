<template>
<!--  <div class="grid grid-cols-4">-->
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
import ArtistCard from "./components/card";
import axios from "axios";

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
        email: 'front@sweetsally.be',
        'X-AUTH-TOKEN': 'acbefbbac194ea80dd5a27d5d0ce21e616d8e4045dba57aa4bcbce810e545b9714c99f870cd9b7ddc442351b92179ffade2aa348f52fa2391b7cfdc991b997aa-1676210855'
      }
    });
    this.artists = response.data['hydra:member'];
  }
}
</script>