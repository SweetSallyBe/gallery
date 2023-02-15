<template>
  {{ title }}
  <ul>
    <artist-card
        v-for="(artist) in artists"
        :artist="artist"
        :href="artist['@id']"
        :key="artist['@id']"/>
  </ul>
</template>

<script>
import axios from 'axios';
import ArtistCard from './card';

export default {
  name: 'artist-list',
  components: {
    ArtistCard,
  },
  props: {
    title: {
      type: String,
      required: true,
    },
    products: {
      type: Array,
      required: true,
    }
  },
  data() {
    return {
      artists: [],
    }
  },
  async mounted() {
    const response = await axios.get('/api/artists', {
      headers: {
        email: 'front@sweetsally.be',
        'X-AUTH-TOKEN': 'acbefbbac194ea80dd5a27d5d0ce21e616d8e4045dba57aa4bcbce810e545b9714c99f870cd9b7ddc442351b92179ffade2aa348f52fa2391b7cfdc991b997aa-1676210855'
      }
    });
    this.artists = response.data['hydra:member'];
  }
}
</script>