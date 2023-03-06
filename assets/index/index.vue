<template>
  <index-works
      class="index-works"
      :type="type"
  />
</template>

<script>
import IndexWorks from "@/index/components/works";

export default {
  name: 'Index',
  components: {
    IndexWorks,
  },
  data() {
    return {}
  },
  props: {
    type: {
      type: String,
      required: true,
    }
  }
}
</script>