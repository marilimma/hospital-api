  import { useNavigation } from '@react-navigation/native';
  import { Image, ImageBackground, Pressable, ScrollView, StyleSheet, Text, View } from 'react-native';
  import { getUsuarios } from '../api/api';
  import styles from "./styles";

  export default function SplashScreen() {
    const navigation = useNavigation();
    const Logout = async () => {
        console.log('Usuário saiu');

      const [usuarios, setUsuarios] = useState([]);

  useEffect(() => {
    getUsuarios().then(data => setUsuarios(data));
  }, []);

    }

    return (
      <View style={styles.container}>
      //<ImageBackground source={require('../../../assets/images/Abstrato.jpg')} style={styles.fundo} resizeMode="cover">
          <ScrollView contentContainerStyle={styles.scrollContent}>
    
              <View style={styles.row}>
              <Pressable onPress={() => navigation.navigate('Agua')} style={styles.pressable}>
                <Image style={styles.img} source={require('../../../assets/images/agua.png')} />
                <Text style={styles.label}>Agua</Text>
              </Pressable>
            </View>

          </ScrollView>
        </ImageBackground>
      </View>
    );
  }
