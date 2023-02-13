<template>
  {{ title }}
  <ul>
    <li v-for="(artist, index) in artists" :key="index">
      <a :href="artist.href">{{ artist.fullName }}</a>
    </li>
  </ul>
</template>

<script>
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
      artists: [
        {fullName: 'Tim Brouckaert', href: '#2'},
        {fullName: 'Sara Micom', href: '#'},
        {fullName: 'Moana Brouckaert', href: '#'},
        {fullName: 'Ayco Brouckaert', href: '#'},
      ]
    }
  }
}
</script>