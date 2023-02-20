<template>
  <artists-list :title="title"/>
</template>

<script>
import ArtistsList from "../components/artists";

export default {
  name: 'Artists',
  components: {
    ArtistsList,
  },
  data() {
    return {}
  }
}
</script>