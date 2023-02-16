<template>
  {{ title }}
  <div class="flex relative h-96">
    <artist-card
        :class="'border border-blue-800 absolute ' + ' ' + getSize('width') + ' ' + getSize('height') + ' ' + getSize('xpos') + ' ' + getSize('ypos')"
        v-for="(artist) in artists"
        :artist="artist"
        :href="artist['@id']"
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
    getSize(format) {
      let vals;
      switch (format) {
        case 'width':
          vals = ['w-1/12', 'w-2/12', 'w-3/12'];
          break;
        case 'height':
          vals = ['h-64', 'h-72', 'h-80'];
          break;
        case 'xpos':
          vals = ['inset-x-0', 'inset-x-1/4', 'inset-x-2/4'];
          break;
        case 'ypos':
          vals = ['inset-y-0', 'inset-y-1/4', 'inset-y-2/4'];
          break;
        default:
          return '';
      }
      const number = Math.floor(Math.random() * vals.length);
      return vals[number];
    }
  },
  async mounted() {
    const response = await axios.get('/api/artists?itemsPerPage=5', {
      headers: {
        email: 'front@sweetsally.be',
        'X-AUTH-TOKEN': 'acbefbbac194ea80dd5a27d5d0ce21e616d8e4045dba57aa4bcbce810e545b9714c99f870cd9b7ddc442351b92179ffade2aa348f52fa2391b7cfdc991b997aa-1676210855'
      }
    });
    this.artists = response.data['hydra:member'];
  }
}
</script>