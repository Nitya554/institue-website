import pandas as pd
import random
data=[[random.randint(1,100) 
       for _ in range(5)] 
          for _ in range(10)]
df = pd.DataFrame(data, columns=['A', 'B', 'C', 'D', 'E'])
                
df.iloc[1, 2] = None
df.iloc[4, 0] = None
df.iloc[7, 3] = None
df.iloc[5, 4] = None
df.iloc[9, 1] = None
def highlight_nan(s):
    return ['background-color: yellow' if pd.isna(v) else '' for v in s]

styled_df = df.style.apply(highlight_nan, axis=0)
df.to_csv("World Alcohol Consumption 1.csv", index=False)
print(styled_df) 