<template>
  <li :class="$style['item-style']">
    <!--    <a :href="artist['@id']">{{ artist.fullName }}</a>-->
    <a href="#">{{ artist.fullName }}</a>
  </li>

</template>
<script>
export default {
  name: 'artist-card',
  props: {
    artist: {
      type: Object,
      required: true,
    }
  }
}
</script>
<style lang="scss" module>
.item-style {
  @apply border-solid border-b-rose-400;
}
</style>