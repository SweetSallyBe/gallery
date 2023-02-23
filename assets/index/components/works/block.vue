<template>
  <div :class="$style.component">
    <index-work-card
        v-for="(work, index) in worksList"
        :work="work"
        :key="work['@id']"
        :class="cardWith(index)"
    />
  </div>
</template>

<script>
import IndexWorkCard from "@/index/components/works/card";

export default {
  name: 'IndexWorksBlock',
  components: {IndexWorkCard},
  methods: {
    cardWith(cardIndex) {
      if (this.parentIndex % 2) {
        if (cardIndex % 3 === 0) {
          return 'w-full';
        } else {
          return 'w-1/2';
        }
      } else {
        if (cardIndex % 3 !== 2) {
          return 'w-1/2';
        } else {
          return 'w-full';
        }
      }
    }
  },
  props: {
    parentIndex: {
      type: Number,
      required: true,
    },
    worksList: {
      type: Object,
      required: true,
    },
  }
}
</script>

<style lang="scss" module>

.component {
  @apply flex w-1/2 flex-wrap;
}

</style>