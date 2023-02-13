<template>
  {{ title }}
  <ul>
    <li v-for="(artist, index) in artists" :key="artist['@id']">
      <a :href="artist['@id']">{{ artist.fullName }}</a>
    </li>
  </ul>
</template>

<script>
import axios from 'axios';

export default {
  name: 'artist-list',
  props: {
    title: {
      type: String,
      required: true,
    }
  },
  data() {
    return {
      artists: [],
    }
  },
  async mounted() {
    const response = await axios.get('/api/artists');
    this.artists = response.data['hydra:member'];
  }
}
</script>