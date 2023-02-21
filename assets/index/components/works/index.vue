<template>
  <div class="grid grid-cols-3 gap-4 h-screen mb-5">
    <index-work-card
        v-for="(work, index) in works"
        :class="'bg-cover h-64 rounded-2xl ' + getColspans(index)"
        :work="work"
        :href="work.artist"
    />
  </div>
</template>
<script>
import axios from "axios";
import * as jsLib from "@/js/lib.js";
import IndexWorkCard from "@/index/components/works/card";

export default {
  name: 'IndexWorks',
  components: {IndexWorkCard},
  data() {
    return {
      works: [],
    }
  },
  methods: {
    getColspans(index) {
      return jsLib.getColspans(index);
    }
  },
  async mounted() {
    const response = await axios.get('/api/works?itemsPerPage=20', {
      headers: {
        email: jsLib.API_EMAIL,
        'X-AUTH-TOKEN': jsLib.API_TOKEN
      }
    });
    this.works = jsLib.randomize(response.data['hydra:member']);
  }
}
</script>