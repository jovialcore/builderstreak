import { Rettiwt, TweetFilter } from 'rettiwt-api';

const apikey = "YXV0aF90b2tlbj0zNDc1MDgzZTI5Y2RmYWZkMzNkZjcwM2JmZTc4M2JhNjg4Njc4YjdkO2N0MD05ZDJkYzY3YWE0ZTU3OWUyZDE4YzUzMTg4MGNlYWI2NTlhMGY5M2FiZmMxMGY0ZjdmNDJmOGZjY2Q0MWI3ZDQ2MGQ1MDMwMDM3NTBhZTVkNGZlZDQyNDRjY2FiNDNjZDQwOGFjYWIyY2YwYmI0ZDZkMDJmNTQ5NmJiYTNiNTNiNDg3ODdjODNhZGM4ZjFjODVjNDRkZGZjN2M2YWJmYWM1O2tkdD1PSDF1UnY1N2FKdk5ySU40WjJqTjhoOEZwVXR6MlFVTXRmUFJnSjRRO3R3aWQ9dSUzRDc3OTAwOTc4OTc0MTM5MTg3Mg";


const rettiwt = new Rettiwt({ apiKey: apikey});



rettiwt.tweet.search({
    fromUsers: ["jovial_core"],
    hashtags: ['buildInPublic'],
})
    .then(data => {

        // prepare the tweet to be sent to be

        // oldest to newest 

        data.list.sort((a, b) => new Date(a.createdAt) - new Date(b.createdAt))


        // console.log(data.list)

        data = data.list.map(function (tweet) {


            return {
           
                    'id': tweet['id'],

                    'user_id': tweet['tweetBy']['id'],

                    'username': tweet['tweetBy']['userName'],

                    'full_name': tweet['tweetBy']['fullName'],

                    'user_created_at': tweet['tweetBy']['createdAt'],

                    'user_description': tweet['tweetBy']['description'],

                    'is_verified': tweet['tweetBy']['isVerified'],

                    'user_like_count': tweet['tweetBy']['likeCount'],

                    'followers_count': tweet['tweetBy']['followersCount'],

                    'followings_count': tweet['tweetBy']['followingsCount'],

                    'statuses_count': tweet['tweetBy']['statusesCount'],

                    'profile_banner': tweet['tweetBy']['profileBanner'],

                    'profile_image': tweet['tweetBy']['profileImage'],


                    'created_at': tweet['createdAt'],

                    'fullText': tweet['fullText'],

                    'no_of_quotes': tweet['quoteCount'],

                    'no_of_replies': tweet['replyCount'],

                    'no_of_likes': tweet['likeCount'],

                    'no_of_views': tweet['viewCount'],

                    'no_bookmarks': tweet['bookmarkCount'] || 0,

                    'no_of_retweets': tweet['retweetedTweet'] || 0,

                    'no_of_impressions': tweet['viewCount'],

                    'media': tweet['media'] ? tweet['media'].map(media => media.url) : []
                }
            

        })

        const jsonData = JSON.stringify(data);

        console.log(jsonData)


    })
    .catch(err => {
        console.log(err)
    });
