<template>
  <h1>Hey {{ firstName}} - Here come our artists!</h1>
</template>

<script>
export default {
  name: 'Artists',
  data() {
    return {
      firstName: 'Tim'
    }
  }
}
</script>