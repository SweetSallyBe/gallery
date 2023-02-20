<template>
  {{ title }}
  <div class="grid grid-cols-3 gap-4 h-screen mb-5">
    <artist-card
        v-for="(artist, index) in artists"
        :class="'bg-cover rounded-2xl ' + getClasses(index)"
        :artist="artist"
        :href="artist['@id']"
        :index="index"
        :key="artist['@id']"/>
  </div>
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
  methods: {
    getClasses(index) {
      let vals = [
        'col-span-2',
        'col-span-1',
        'col-span-1',
        'col-span-2',
      ]
      return vals[index];
    },
  },
  async mounted() {
    const response = await axios.get('/api/artists?itemsPerPage=4&front=true', {
      headers: {
        email: 'front@sweetsally.be',
        'X-AUTH-TOKEN': 'acbefbbac194ea80dd5a27d5d0ce21e616d8e4045dba57aa4bcbce810e545b9714c99f870cd9b7ddc442351b92179ffade2aa348f52fa2391b7cfdc991b997aa-1676210855'
      }
    });
    this.artists = response.data['hydra:member'];
  }
}
</script>