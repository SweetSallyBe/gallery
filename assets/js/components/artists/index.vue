<template>
  {{ title }}
  <div class="flex relative h-screen">
    <artist-card
        v-for="(artist, index) in artists"
        :class="'bg-cover border border-blue-800 absolute ' + ' ' + getSize('width', index) + ' ' + getSize('height', index) + ' ' + getSize('xpos', index) + ' ' + getSize('ypos', index)"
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
    getSize(format, index) {
      let vals;
      switch (format) {
        case 'width':
          vals = ['w-4/12', 'w-2/12', 'w-4/12', 'w-2/12', 'w-1/12'];
          break;
        case 'height':
          vals = ['h-64', 'h-72', 'h-80', 'h-64', 'h-48'];
          break;
        case 'xpos':
          vals = ['left-1/4', 'left-0', 'left-1/2', 'right-0', 'right-7'];
          break;
        case 'ypos':
          vals = ['top-0', 'bottom-0', 'top-1/2', 'top-0', 'bottom-0'];
          break;
        default:
          return '';
      }
      return vals[index];
    }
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