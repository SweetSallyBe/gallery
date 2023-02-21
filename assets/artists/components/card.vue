<template>
  <div v-if="!(index%2)" class="grid grid-cols-4 h-48">
    <artist-card-photo
        :class="'border ' + getWidth('left', index)"
    />
    <artist-card-detail
        :class="'border ' + getWidth('right', index)"
        :artist="artist" :href="href"
    />
  </div>
  <div v-else class="grid grid-cols-4 h-48">
    <artist-card-detail
        :class="'border ' + getWidth('left', index)"
        :artist="artist" :href="href"
    />
    <artist-card-photo
        :class="'border ' + getWidth('right', index)"
    />
  </div>
</template>
<script>
import ArtistCardPhoto from "./card-photo";
import ArtistCardDetail from "./card-detail";

export default {
  name: 'artist-card',
  components: {ArtistCardDetail, ArtistCardPhoto},
  methods: {
    getWidth(position, index) {
      let myClass;
      if (position == 'right') {
        if (index % 2) {
          myClass = 'col-span-1';
        } else {
          myClass = 'col-span-3';
        }
      } else {
        if (index % 2) {
          myClass = 'col-span-3';
        } else {
          myClass = 'col-span-1';
        }
      }
      console.log(myClass)
      return myClass;
    }
  },
  props: {
    // title: {
    //   type: String,
    //   required: true,
    // },
    artist: {
      type: Object,
      required: true,
    },
    href: {
      type: String,
      required: true,
    },
    index: {
      // type: integer,
      // required: true,
    }
  }
}
</script>