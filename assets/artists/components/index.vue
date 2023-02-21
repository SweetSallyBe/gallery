<template>
  <div>
    <artist-card
        v-for="(artist, index) in artists"
        :artist="artist"
    />
  </div>
</template>
<script>
import axios from 'axios';
import ArtistCard from './card';

export default {
  name: 'artist-overview-tmp',
  components: {
    ArtistCard,
  },
  props: {
    artists: {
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