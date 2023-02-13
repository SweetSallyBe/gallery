<template>
  <h1>Hey {{ firstName }} - Here come our artists!</h1>
  <artists-list :title="title" />
</template>

<script>
import ArtistsList from "../components/artists-list";

export default {
  name: 'Artists',
  components: {
    ArtistsList,
  },
  data() {
    return {
      firstName: 'Tim',
      title: 'dit is den titel',
      // artists: {['joske', 'marcel']}
    }
  }
}
</script>